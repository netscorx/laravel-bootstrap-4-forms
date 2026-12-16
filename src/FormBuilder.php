<?php

namespace NetoJose\Bootstrap4Forms;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\ViewErrorBag;

class FormBuilder
{
    private array $attrs = [];

    public function attr(string $key): mixed
    {
        return $this->attrs[$key] ?? null;
    }

    public function set(string $key, $value): void
    {
        $formatter = 'format' . ucfirst($key);
        if (method_exists($this, $formatter)) {
            $value = $this->$formatter($value);
        }
        $this->attrs[$key] = $value;
    }

    private function formatMethod($value)
    {
        return strtolower($value);
    }

    private function formatFormData($value)
    {
        if (is_object($value) && method_exists($value, 'toArray')) {
            return $value->toArray();
        }
        return $value;
    }

    private function formatOptions($value)
    {
        extract($this->get('optionIdKey', 'optionValueKey'));

        $idKey = $optionIdKey ?? 'id';
        $valueKey = $optionValueKey ?? 'name';

        $options = [];
        foreach ($value as $key => $item) {
            if (is_object($item) && !$item instanceof Htmlable) {
                $options[$item->{$idKey}] = $item->{$valueKey};
                continue;
            }
            $options[$key] = $item;
        }
        return $options;
    }

    public function render(): string
    {
        $render = $this->attrs['render'];
        $methodName = 'render' . ucfirst($render);
        $output = $this->$methodName();
        $this->resetAttributes();
        return $output;
    }

    private function renderFormOpen(): string
    {
        extract($this->get('id', 'method', 'url', 'formMultipart', 'formInline', 'autocomplete'));

        if (!$method) {
            $method = 'post';
        }

        $enctype = $formMultipart ? 'multipart/form-data' : null;

        $attrs = $this->buildHtmlAttrs([
            'method' => in_array($method, ['get', 'post']) ? $method : 'post',
            'action' => $url,
            'enctype' => $enctype,
            'autocomplete' => $autocomplete,
            'class' => $formInline ? 'form-inline' : null,
            'id' => $id
        ]);

        $output = '<form ' . $attrs . '>';

        if ($method !== 'get') {
            $output .= csrf_field();
            if ($method !== 'post') {
                $output .= method_field($method);
            }
        }

        return $output;
    }

    private function renderFormClose(): string
    {
        $this->resetAttributes(true);
        return '</form>';
    }

    private function renderFieldsetOpen(): string
    {
        $output = '<fieldset>';
        extract($this->get('legend'));

        if ($legend) {
            $output .= '<legend>' . $this->getText($legend) . '</legend>';
        }

        return $output;
    }

    private function renderFieldsetClose(): string
    {
        return '</fieldset>';
    }

    private function renderErrors(): string
    {
        $errors = $this->errors()->all();
        if (count($errors) < 1) {
            return '';
        }

        extract($this->get('errorsHeader', 'id'));
        $attrs = $this->buildHtmlAttrs(['class' => 'alert alert-danger', 'role' => 'alert', 'id' => $id]);
        $output = '<div ' . $attrs . '>';
        if ($errorsHeader) {
            $output .= '<h4 class="alert-heading">' . $this->getText($errorsHeader) . '</h4>';
        }
        $output .= '<ul class="list-unstyled">';
        foreach ($errors as $error) {
            $output .= '<li>' . e($error) . '</li>';
        }
        return $output . '</ul></div>';
    }

    private function renderInput(): string
    {
        extract($this->get('append', 'prepend'));
        $attributes = $this->getInputAttributes();
        $attrs = $this->buildHtmlAttrs($attributes);

        $input = '<input ' . $attrs . '>';

        if ($prepend || $append) {
            $input = '<div class="input-group">'
                . ($prepend ? '<div class="input-group-prepend"><span class="input-group-text">' . $prepend . '</span></div>' : '')
                . $input
                . ($append ? '<div class="input-group-append"><span class="input-group-text">' . $append . '</span></div>' : '')
                . '</div>';
        }

        return $this->wrapperInput($input);
    }

    private function renderSelect(): string
    {
        extract($this->get('options', 'nullValue'));
        $fieldValue = $this->getValue();
        $arrValues = is_array($fieldValue) ? $fieldValue : [$fieldValue];
        $optionsList = '';

        if ($nullValue) {
            $options = ['' => $nullValue] + $options;
        }

        foreach ($options as $value => $label) {
            $config = [];
            if (is_array($label)) {
                $config = explode(' ', $label['config'] ?? '');
                $label = $label['label'] ?? '';
            }
            $attrs = $this->buildHtmlAttrs([
                'value' => $value,
                'hidden' => in_array('hidden', $config, true),
                'disabled' => in_array('disabled', $config, true),
                'selected' => in_array((string) $value, $arrValues),
            ], false);
            $optionsList .= '<option ' . $attrs . '>' . e($label) . '</option>';
        }

        $attributes = $this->getInputAttributes();
        $attrs = $this->buildHtmlAttrs($attributes);
        return $this->wrapperInput('<select ' . $attrs . '>' . $optionsList . '</select>');
    }

    private function renderTextarea(): string
    {
        $attributes = $this->getInputAttributes();
        $value = $attributes['value'];
        unset($attributes['value']);
        $attrs = $this->buildHtmlAttrs($attributes);
        return $this->wrapperInput('<textarea ' . $attrs . '>' . htmlspecialchars($value) . '</textarea>');
    }

    private function renderCheckbox(): string
    {
        $attributes = $this->getInputAttributes();
        $attrs = $this->buildHtmlAttrs($attributes);
        return $this->wrapperRadioCheckbox('<input ' . $attrs . '>');
    }

    private function renderRadio(): string
    {
        $attributes = $this->getInputAttributes();
        $attrs = $this->buildHtmlAttrs($attributes);
        return $this->wrapperRadioCheckbox('<input ' . $attrs . '>');
    }

    private function renderAnchor(): string
    {
        extract($this->get('url', 'value'));
        $class = $this->getBtnAnchorClasses();
        $attrs = $this->buildHtmlAttrs(['href' => $url, 'class' => $class]);
        return '<a ' . $attrs . '>' . $value . '</a>';
    }

    private function renderButton(): string
    {
        extract($this->get('type', 'value', 'disabled', 'extraClasses'));
        $class = $this->getBtnAnchorClasses();

        if ($extraClasses) {
            $class .= ' ' . implode(' ', $extraClasses);
        }

        $attrs = $this->buildHtmlAttrs(['type' => $type, 'class' => $class, 'disabled' => $disabled]);
        return '<button ' . $attrs . '>' . $value . '</button>';
    }

    private function getBtnAnchorClasses(): string
    {
        extract($this->get('size', 'color', 'outline', 'block', 'type', 'value', 'formInline'));
        return $this->createAttrsList(
            'btn',
            [$size, 'btn-' . $size],
            [$color, 'btn-' . ($outline ? 'outline-' : '') . $color],
            [$block, 'btn-block'],
            [$formInline, 'mx-sm-2']
        );
    }

    private function isRadioOrCheckbox(): bool
    {
        extract($this->get('render'));
        return in_array($render, ['checkbox', 'radio']);
    }

    private function getInputAttributes(): array
    {
        extract($this->get('render', 'type', 'multiple', 'name', 'size', 'placeholder', 'help', 'disabled', 'readonly', 'required', 'autocomplete', 'min', 'max', 'value', 'checked', 'formData', 'disableValidation', 'extraClasses', 'custom'));

        $isRadioOrCheckbox = $this->isRadioOrCheckbox();
        $type = $isRadioOrCheckbox ? $render : $type;

        $class = 'form-check-input';
        if ($custom) {
            $class = $this->customClass('input');
        } elseif (!$isRadioOrCheckbox) {
            $class = 'form-control';
            switch ($type) {
                case 'file':
                    $class .= '-file';
                    break;
                case 'range':
                    $class .= '-range';
                    break;
            }

            if ($size) {
                $class .= ' form-control-' . $size;
            }
        }

        if ($extraClasses) {
            $class .= ' ' . implode(' ', $extraClasses);
        }

        $id = $this->getId();

        if (!$disableValidation && $this->errors()->count() > 0) {
            $class .= $this->errors()->has($name) ? ' is-invalid' : ' is-valid';
        }

        $attributes = [
            'type' => $type,
            'name' => $name,
            'id' => $id
        ];

        if ($render !== 'select') {
            $attributes['value'] = $this->getValue();
        } else {
            $attributes['multiple'] = $multiple;
        }

        // If the field is a hidden field, we don't need add more attributes
        if ($type === 'hidden') {
            return $attributes;
        }

        if ($isRadioOrCheckbox) {
            if ($this->hasOldInput()) {
                $isChecked = $this->valuesMatch(old($name), $value);
            } else {
                $isChecked = isset($formData[$name]) ? $this->valuesMatch($formData[$name], $value) : $checked;
            }
            $attributes['checked'] = $isChecked;
        }

        return array_merge($attributes, [
            'class' => $class,
            'min' => $min,
            'max' => $max,
            'autocomplete' => $autocomplete,
            'placeholder' => $this->getText($placeholder),
            'aria-describedby' => $help ? 'help-' . $id : null,
            'disabled' => $disabled,
            'readonly' => $readonly,
            'required' => $required
        ]);
    }

    /**
     * Whether a submitted or filled value selects a checkbox/radio with the
     * given value. Checkboxes default to the value "true", so boolean-ish
     * values (true, 1, "1", "on") match it and false, 0, "0" do not.
     */
    private function valuesMatch($current, $value): bool
    {
        if (!is_scalar($current) && $current !== null) {
            return false;
        }

        if (is_bool($current) || in_array($value, ['true', 'on'], true)) {
            return filter_var($current, FILTER_VALIDATE_BOOLEAN) === filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        return (string) $current === (string) $value;
    }

    private function renderLabel(?string $text = null, ?string $class = null): string
    {
        extract($this->get('label', 'formInline', 'render', 'custom'));

        if ($class === null) {
            $class = '';
            if ($custom) {
                $class = $this->customClass('label');
            } elseif (in_array($render, ['checkbox', 'radio'])) {
                $class = 'form-check-label';
            }
        }

        if ($formInline) {
            $class = join(' ', [$class, 'mx-sm-2']);
        }

        $id = $this->getId();
        $attrs = $this->buildHtmlAttrs([
            'for' => $id,
            'class' => $class
        ], false);
        return '<label ' . $attrs . '>' . $this->getText($text ?? $label) . '</label>';
    }

    private function getText($key)
    {
        extract($this->get('formLocale'));
        if ($formLocale) {
            return __($formLocale . '.' . $key);
        }
        return $key;
    }

    private function resetAttributes(bool $resetAll = false): void
    {
        // Remove all attributes
        if ($resetAll) {
            $this->attrs = [];
            return;
        }

        // Keep attributes which key starting with 'form'
        $this->attrs = array_filter($this->attrs, function ($key) {
            return substr($key, 0, 4) === 'form';
        }, ARRAY_FILTER_USE_KEY);
    }

    private function wrapperInput(string $input): string
    {
        extract($this->get('type', 'help', 'wrapperAttrs', 'formInline', 'name', 'custom', 'placeholder'));

        if ($type === 'hidden') {
            return $input;
        }

        $id = $this->getId();
        $helpText = $help ? '<small id="help-' . $id . '" class="form-text text-muted">' . $this->getText($help) . '</small>' : '';
        $error = $this->getInputErrorMarkup($name);
        $attrs = $wrapperAttrs ?? [];
        $attrs['class'] = $this->createAttrsList(
            $attrs['class'] ?? null,
            $formInline ? 'input-group' : 'form-group'
        );
        $attributes = $this->buildHtmlAttrs($attrs, false);

        // Bootstrap's custom file input: the field label sits above, and the
        // custom-file-label inside the control shows the placeholder text.
        if ($custom && $type === 'file') {
            $label = $this->renderLabel(null, '');
            $fileLabel = $this->renderLabel($placeholder ?? 'Choose file', $this->customClass('label'));
            return '<div ' . $attributes . '>' . $label
                . '<div class="' . $this->customClass('wrapper') . '">' . $input . $fileLabel . $error . '</div>'
                . $helpText . '</div>';
        }

        return '<div ' . $attributes . '>' . $this->renderLabel() . $input . $helpText . $error . '</div>';
    }

    private function wrapperRadioCheckbox(string $input): string
    {
        extract($this->get('inline', 'name', 'wrapperAttrs', 'custom'));

        $attrs = $wrapperAttrs ?? [];
        $attrs['class'] = $this->createAttrsList(
            $custom ? $this->customClass('wrapper') : 'form-check',
            [$inline && !$custom, 'form-check-inline'],
            $attrs['class'] ?? null
        );
        $attributes = $this->buildHtmlAttrs($attrs, false);
        $label = $this->renderLabel();
        $error = $this->getInputErrorMarkup($name);
        return '<div ' . $attributes . '>' . $input . $label . $error . '</div>';
    }

    private function getInputErrorMarkup(string $name): string
    {
        extract($this->get('disableValidation'));

        if ($disableValidation) {
            return '';
        }

        $error = $this->errors()->first($name);
        if (!$error) {
            return '';
        }
        return '<div class="invalid-feedback">' . e($error) . '</div>';
    }

    private function getId(): string
    {
        extract($this->get('id', 'name', 'formIdPrefix', 'render', 'value'));

        if ($id) {
            return $id;
        }

        return ($formIdPrefix ?? 'inp-') . $name . ($render === 'radio' ? '-' . $value : '');
    }

    private function hasOldInput(): bool
    {
        return count((array) old()) !== 0;
    }

    private function getValue()
    {
        extract($this->get('name', 'value', 'formData'));
        if ($this->isRadioOrCheckbox()) {
            return $value;
        }

        if ($this->hasOldInput()) {
            if (isset(old()[$name])) {
                return old($name, $value);
            }
        }

        $fromFill = $formData[$name] ?? null;

        return $value ?? $fromFill;
    }

    private function buildHtmlAttrs(array $attributes, $appendAttrs = true): string
    {

        if ($appendAttrs) {
            extract($this->get('attrs'));
            $fieldAttrs = $attrs ?? [];
            $class = $this->createAttrsList($attributes['class'] ?? null, $fieldAttrs['class'] ?? null);
            if ($class) {
                $attributes['class'] = $class;
            }
            $attributes = array_merge($fieldAttrs, $attributes);
        }

        return join(' ', array_filter(
            array_map(function ($key) use ($attributes) {
                $value = $attributes[$key];
                if (is_bool($value)) {
                    return $value ? $key : '';
                } elseif ($value !== null) {
                    return $key . '="' . htmlspecialchars($value) . '"';
                }
                return '';
            }, array_keys($attributes))
        ));
    }

    /**
     * Bootstrap custom-forms class for one element ('input', 'wrapper' or
     * 'label') of the current field
     */
    private function customClass(string $element = 'input'): string
    {
        extract($this->get('type', 'size', 'inline', 'render'));

        $type = $type ?? $render;

        switch ($type) {
            case 'checkbox':
            case 'radio':
            case 'switch':
                return match ($element) {
                    'input' => 'custom-control-input',
                    'wrapper' => $this->createAttrsList('custom-control', 'custom-' . $type, [$inline, 'custom-control-inline']),
                    default => 'custom-control-label',
                };
            case 'select':
                return $element === 'input' ? $this->createAttrsList('custom-select', [$size, 'custom-select-' . $size]) : '';
            case 'range':
                return $element === 'input' ? 'custom-range' : '';
            case 'file':
                return match ($element) {
                    'input' => 'custom-file-input',
                    'wrapper' => 'custom-file',
                    default => 'custom-file-label',
                };
            default:
                // Bootstrap 4 has no custom variant of text-like inputs
                return match ($element) {
                    'input' => $this->createAttrsList('form-control', [$size, 'form-control-' . $size]),
                    default => '',
                };
        }
    }

    private function createAttrsList(...$items): string
    {
        $attrs = [];
        foreach ($items as $item) {
            if (is_array($item)) {
                $item = $item[0] ? $item[1] : null;
            }
            $attrs[] = $item;
        }
        return join(' ', array_filter($attrs));
    }

    private function errors()
    {
        $errors = session('errors', app(ViewErrorBag::class));
        extract($this->get('formErrorBag'));
        if ($formErrorBag) {
            $errors = $errors->{$formErrorBag};
        }
        return $errors;
    }

    private function get(...$keys): array
    {
        $return = [];
        foreach ($keys as $key) {
            $return[$key] = $this->attrs[$key] ?? null;
        }
        return $return;
    }
}
