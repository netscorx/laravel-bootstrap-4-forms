# Bootstrap 4 forms for Laravel

This is a package for creating Bootstrap 4 styled form elements in Laravel 12 and 13 on PHP 8.2 or newer.

It is a maintained fork of [netojose/laravel-bootstrap-4-forms](https://github.com/netojose/laravel-bootstrap-4-forms), which stopped at 3.0.5 and does not run cleanly on PHP 8.4. On top of upstream it adds [input addons](#input-addons), [extra classes](#extra-classes), [an empty select option](#empty-select-option), [`getValue()`](#reading-filled-values) and opt-in [Bootstrap custom controls](#bootstrap-custom-controls). The PHP namespace is still `NetoJose\Bootstrap4Forms`, so code written for upstream keeps working.

## Features

-   Labels
-   Error messages
-   Bootstrap 4 markup and classes (including state, colors, and sizes)
-   Error validation messages
-   Form fill (using Model instance, array or after form submission when a validation error occurs)
-   Internationalization
-   Add parameters using php chaining approach
-   No Laravel Collective dependency

## Introduction

### Before

```html
<div class="form-group">
    <label for="username">Username</label>
    <input
        type="text"
        class="form-control @if($errors->has('username')) is-invalid @endif "
        id="username"
        value="{{old('username', $username)}}"
    />
    @if($errors->has('username'))
    <div class="invalid-feedback">{{$errors->first('username')}}</div>
    @endif
</div>
```

### After

```php
Form::text('username', 'Username')
```

## Installation

The fork is not on Packagist. Add the repository to your `composer.json`:

```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/netscorx/laravel-bootstrap-4-forms"
    }
]
```

Then require it:

```bash
composer require netscorx/laravel-bootstrap-4-forms
```

Package discovery registers the service provider and the `Form` facade.

## Usage

### Basic form controls

#### Opening and closing a form

```php
// Opening a form using POST method

{!!Form::open()!!}
// ... Form components here
{!!Form::close()!!}
```

> Opening the form will add \_token field automatically for you

#### Inline form

```php
// Making all inputs inline
{!!Form::open()->formInline()!!}

// You can use FALSE to turn off disable form inline
{!!Form::open()->formInline(false)!!}
```

#### Fieldset

| Param    | Type   | Default | Description     |
| -------- | ------ | ------- | --------------- |
| \$legend | string | null    | Fieldset Legend |

```php
// Example
{!!Form::fieldsetOpen('Legend title')!!}
// ... fieldset content
{!!Form::fieldsetClose()!!}
```

### Basic inputs

#### Text inputs

| Param     | Type   | Default | Description   |
| --------- | ------ | ------- | ------------- |
| \$name    | string | null    | Input name    |
| \$label   | string | null    | Input label   |
| \$default | string | null    | Default value |

```php
// Example
{!!Form::text('name', 'User name')!!}
```

##### Textarea

| Param     | Type   | Default | Description   |
| --------- | ------ | ------- | ------------- |
| \$name    | string | null    | Input name    |
| \$label   | string | null    | Input label   |
| \$default | string | null    | Default value |

```php
// Example
{!!Form::textarea('description', 'Description')!!}
```

##### Select

| Param     | Type   | Default | Description    |
| --------- | ------ | ------- | -------------- |
| \$name    | string | null    | Input name     |
| \$label   | string | null    | Input label    |
| \$options | array  | []      | Select options |
| \$default | string | null    | Default value  |

```php
// Example
{!!Form::select('city', 'Choose your city', [1 => 'Gotham City', 2 => 'Springfield'])!!}
```

##### Options

| Param      | Type     | Default | Description   |
| ---------- | -------- | ------- | ------------- |
| \$options  | iterable | []      | Options list  |
| \$valueKey | string   | null    | key for value |
| \$idKey    | string   | null    | key for id    |

```php
// Example

// With array
{!!Form::select('city', 'Choose your city')->options([1 => 'Gotham City', 2 => 'Springfield'])!!}

// With collection
$cities = collect([1 => 'Gotham City', 2 => 'Springfield'])
{!!Form::select('city', 'Choose your city')->options($cities)!!}

// With model collection
$cities = \App\City::all();
{!!Form::select('city', 'Choose your city')->options($cities)!!}

// Your model should have id and name attributes. If the keys differ, pass them as the second and third parameters (the second can also name a model accessor)
$cities = \App\City::all();
{!!Form::select('city', 'Choose your city')->options($cities, 'city_name', 'id_object_field')!!}

// With collections, use prepend (https://laravel.com/docs/collections#method-prepend) to add an empty first option such as "Choose your city", or see withNull() below
$cities = \App\City::all();
{!!Form::select('city', 'Choose your city')->options($cities->prepend('Choose your city', ''))!!}

// An option can be an array with a label and a space-separated config of "hidden" and/or "disabled"
// Option labels are escaped; pass an Illuminate\Support\HtmlString to output raw HTML
{!!Form::select('city', 'Choose your city', ['' => ['label' => 'Choose your city', 'config' => 'hidden disabled'], 1 => 'Gotham City'])!!}
```

##### Empty select option

| Param   | Type   | Default                     | Description         |
| ------- | ------ | --------------------------- | ------------------- |
| \$label | string | '- Select {field label} -' | Empty option label |

```php
// Example
{!!Form::select('city', 'City', $cities)->withNull()!!}           // "- Select City -"
{!!Form::select('city', 'City', $cities)->withNull('Any city')!!}
```

##### Checkbox

| Param     | Type    | Default | Description   |
| --------- | ------- | ------- | ------------- |
| \$name    | string  | null    | Input name    |
| \$label   | string  | null    | Input label   |
| \$value   | string  | 'true'  | Input value   |
| \$checked | boolean | null    | Default value |

```php
// Example
{!!Form::checkbox('orange', 'Orange')!!}
```

With the default value `'true'`, a filled value of `true`, `1`, `'1'` or `'on'` checks the box, and `false`, `0`, `'0'` or an empty value leaves it unchecked. That matches boolean model casts and unchecked boxes missing from a submitted form.

##### Switch

| Param     | Type    | Default | Description   |
| --------- | ------- | ------- | ------------- |
| \$name    | string  | null    | Input name    |
| \$label   | string  | null    | Input label   |
| \$value   | string  | 'true'  | Input value   |
| \$checked | boolean | null    | Default value |

```php
// Example
{!!Form::switch('active', 'Active')!!}
```

A switch is always rendered as a Bootstrap custom control.

##### Radio

| Param     | Type    | Default | Description   |
| --------- | ------- | ------- | ------------- |
| \$name    | string  | null    | Input name    |
| \$label   | string  | null    | Input label   |
| \$value   | string  | null    | Input value   |
| \$checked | boolean | null    | Default value |

```php
// Example
{!!Form::radio('orange', 'Orange')!!}
```

##### File

| Param   | Type   | Default | Description |
| ------- | ------ | ------- | ----------- |
| \$name  | string | null    | Input name  |
| \$label | string | null    | Input label |

```php
// Example
{!!Form::file('doc', 'Document')!!}
```

#### Date inputs

| Param     | Type   | Default | Description   |
| --------- | ------ | ------- | ------------- |
| \$name    | string | null    | Input name    |
| \$label   | string | null    | Input label   |
| \$default | string | null    | Default value |

```php
// Example
{!!Form::date('birthday', 'Birthday')!!}
```

#### Tel inputs

| Param     | Type   | Default | Description   |
| --------- | ------ | ------- | ------------- |
| \$name    | string | null    | Input name    |
| \$label   | string | null    | Input label   |
| \$default | string | null    | Default value |

```php
// Example
{!!Form::tel('number', 'Phone number')!!}
```

#### Time inputs

| Param     | Type   | Default | Description   |
| --------- | ------ | ------- | ------------- |
| \$name    | string | null    | Input name    |
| \$label   | string | null    | Input label   |
| \$default | string | null    | Default value |

```php
// Example
{!!Form::time('hour', 'Meeting hour')!!}
```

#### URL inputs

| Param     | Type   | Default | Description   |
| --------- | ------ | ------- | ------------- |
| \$name    | string | null    | Input name    |
| \$label   | string | null    | Input label   |
| \$default | string | null    | Default value |

```php
// Example
{!!Form::urlInput('website', 'You website')!!}
```

#### Range inputs

| Param     | Type   | Default | Description   |
| --------- | ------ | ------- | ------------- |
| \$name    | string | null    | Input name    |
| \$label   | string | null    | Input label   |
| \$default | string | null    | Default value |

```php
// Example
{!!Form::range('name', 'User name')!!}
```

##### Hidden

| Param     | Type    | Default | Description   |
| --------- | ------- | ------- | ------------- |
| \$name    | string  | null    | Input name    |
| \$default | boolean | null    | Default value |

```php
// Example
{!!Form::hidden('user_id')!!}
```

##### Anchor

| Param   | Type   | Default | Description |
| ------- | ------ | ------- | ----------- |
| \$value | string | null    | Anchor text |
| \$url   | string | null    | Anchor url  |

```php
// Example
{!!Form::anchor("Link via parameter", 'foo/bar')!!}
```

##### Buttons

| Param   | Type   | Default | Description  |
| ------- | ------ | ------- | ------------ |
| \$value | string | null    | Button value |
| \$color | string | null    | Button color |
| \$size  | string | null    | button size  |

###### Submit

```php
// Example
{!!Form::submit("Send form")!!}
```

###### Button

```php
// Example
{!!Form::button("Do something", "warning", "lg")!!}
```

###### Reset

```php
// Example
{!!Form::reset("Clear form")!!}
```

### Chainable methods

> This package uses [method chaining](https://en.wikipedia.org/wiki/Method_chaining), so every option is set by calling another method.

### Input addons

Wraps the input in a Bootstrap `input-group`. The content is not escaped, so it can hold icon markup; never pass user input.

| Param  | Type   | Default | Description    |
| ------ | ------ | ------- | -------------- |
| \$html | string |         | Addon content  |

```php
// Examples
{!!Form::text('amount', 'Amount')->prepend('£')!!}
{!!Form::text('weight', 'Weight')->append('kg')!!}
```

### Extra classes

Adds classes to the input, select, textarea, checkbox, radio or button element itself (use `wrapperAttrs` for the wrapper).

| Param     | Type  | Default | Description  |
| --------- | ----- | ------- | ------------ |
| \$classes | array |         | CSS classes  |

```php
// Examples
{!!Form::text('starts_at', 'Starts at')->addClasses(['datepicker'])!!}
{!!Form::submit('Save')->addClasses(['mt-2'])!!}
```

### Bootstrap custom controls

Controls use the plain Bootstrap classes by default. Call `custom()` to render [Bootstrap 4 custom forms](https://getbootstrap.com/docs/4.6/components/forms/#custom-forms) markup for selects, checkboxes, radios, files and ranges.

```php
// Examples
{!!Form::select('city', 'City', $cities)->custom()->sm()!!}  // custom-select custom-select-sm
{!!Form::checkbox('terms', 'I agree')->custom()->inline()!!}
{!!Form::file('photo', 'Photo')->custom()->placeholder('Pick a JPEG')!!}  // placeholder fills the custom-file-label, "Choose file" by default
```

Bootstrap does not update the custom file label with the chosen filename; use a small script such as [bs-custom-file-input](https://github.com/Johann-S/bs-custom-file-input) for that.

### Reading filled values

`getValue()` returns a field from the data passed to `fill()`, or `''` when it is missing.

```php
{!!Form::open()->fill($user)!!}
@if (Form::getValue('role') === 'admin') ... @endif
```

### Filling a form

| Param  | Type         | Default | Description              |
| ------ | ------------ | ------- | ------------------------ |
| \$data | object/array | array   | Data fo fill form inputs |

```php
// Examples

// With initial data using a Model instance
$user = User::find(1);
{!!Form::open()->fill($user)!!}

// With initial array data
$user = ['name' => 'Jesus', 'age' => 33];
{!!Form::open()->fill($user)!!}
```

### Url

Use in anchors and forms openings

| Param | Type   | Default | Description |
| ----- | ------ | ------- | ----------- |
| \$url | string | null    | Url         |

```php
// Example
{!!Form::anchor("Link via url")->url('foo/bar')!!}
```

### Route

Use in anchors and forms openings

| Param   | Type   | Default | Description |
| ------- | ------ | ------- | ----------- |
| \$route | string | null    | Route name  |

```php
// Example
{!!Form::anchor("Link via route")->route('home')!!}
```

### Error Bag

Use if you have more then one form per page. You set an identifier for each form, and the errors will be attached for that specific form

| Param   | Type   | Default | Description    |
| ------- | ------ | ------- | -------------- |
| \$value | string | null    | Error bag name |

```php
// Example: attach this form to a error bag called "registerErrorBag"
{!!Form::open()->route('register.post')->errorBag("registerErrorBag")!!}

// ------------------------------------------------------

// Now, in your controller (register.post route), you can redirect the user to a form page again, with erros inside a error bag called "registerErrorBag"
public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        // ... rules here
    ]);

    if ($validator->fails()) {
        return redirect()
            ->route('register.form')
            ->withInput()
            ->withErrors($validator, 'registerErrorBag');
    }

    // Proced to register here
}

// ------------------------------------------------------

// If your validation is on a Form Request, you can add a protected method "$errorBag" to set a ErrorBag name

class RegisterRequest extends FormRequest
{

    protected $errorBag = 'registerErrorBag';

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // ... rules here
        ];
    }
}
```

### Errors

Show all errors inside a panel

| Param   | Type   | Default | Description |
| ------- | ------ | ------- | ----------- |
| \$title | string | null    | Panel title |

```php
// Example
{!!Form::errors("The form has errors")!!}
```

### Disable validation messages

Disable success/error status and validation error message

| Param      | Type    | Default | Description     |
| ---------- | ------- | ------- | --------------- |
| \$disabled | boolean | false   | Disabled status |

```php
// Example
{!!Form::text('username', 'User name')->disableValidation()!!}

// You can use FALSE to turn off disable validation (to enable it)
{!!Form::text('username', 'User name')->disableValidation(false)!!}
```

### Checked

Set the checkbox/radio checked status

| Param     | Type    | Default | Description    |
| --------- | ------- | ------- | -------------- |
| \$checked | boolean | true    | Checked status |

```php
// Examples

// Using readonly field
{!!Form::checkbox('agree', 'I agree')->checked()!!}

// You can use FALSE to turn off checked status
{!!Form::checkbox('agree', 'I agree')->checked(false)!!}
```

### Inline

Set the checkbox/radio checked status

```php
// Examples
{!!Form::radio('orange', 'Orange')->inline()!!}

{!!Form::checkbox('orange', 'Orange')->inline()!!}

// You can use FALSE to turn off inline status
{!!Form::checkbox('orange', 'Orange')->inline(false)!!}
```

### Placeholder

| Param         | Type   | Default | Description      |
| ------------- | ------ | ------- | ---------------- |
| \$placeholder | string | null    | Placeholder text |

```php
// Example
{!!Form::text('name', 'Name')->placeholder('Input placeholder')!!}
```

### Select Multiple

```php
// Example
{!!Form::select('city', 'Choose your city', [1 => 'Gotham City', 2 => 'Springfield'])->multiple()!!}
```

### Locale

Using locale, the package will look for a resources/lang/{CURRENT_LANG}/forms/user.php language file and uses labels and help texts as keys for replace texts

```php
// Example
{!!Form::open()->locale('forms.user')!!}
```

### Help Text

| Param  | Type   | Default | Description |
| ------ | ------ | ------- | ----------- |
| \$text | string | null    | Help text   |

```php
// Example
{!!Form::text('name', 'Name')->help('Help text here')!!}
```

### Custom attributes

| Param   | Type  | Default | Description             |
| ------- | ----- | ------- | ----------------------- |
| \$attrs | array | []      | Custom input attributes |

```php
// Example
{!!Form::text('name', 'Name')->attrs(['data-foo' => 'bar', 'rel'=> 'baz'])!!}
```

### Custom attributes in wrapper div (\<div class="form-group">...\</div>)

| Param   | Type  | Default | Description             |
| ------- | ----- | ------- | ----------------------- |
| \$attrs | array | []      | Custom input attributes |

```php
// Example
{!!Form::text('name', 'Name')->wrapperAttrs(['data-foo' => 'bar', 'id'=> 'name-wrapper'])!!}
```

### Readonly

| Param    | Type    | Default | Description      |
| -------- | ------- | ------- | ---------------- |
| \$status | boolean | true    | Read only status |

```php
// Examples

// Using readonly field
{!!Form::text('name', 'Name')->readonly()!!}

// You can use FALSE to turn off readonly status
{!!Form::text('name', 'Name')->readonly(false)!!}
```

### Disabled

| Param    | Type    | Default | Description     |
| -------- | ------- | ------- | --------------- |
| \$status | boolean | true    | Disabled status |

```php
// Examples

// Disabling a field
{!!Form::text('name', 'Name')->disabled()!!}

// Disabling a fieldset
{!!Form::fieldsetOpen('User data')->disabled()!!}

// You can use FALSE to turn off disabled status
{!!Form::text('name', 'Name')->disabled(false)!!}
```

### Block

| Param    | Type    | Default | Description     |
| -------- | ------- | ------- | --------------- |
| \$status | boolean | true    | Disabled status |

```php
// Examples

// Disabling a field
{!!Form::text('name', 'Name')->block()!!}

// You can use FALSE to turn off block status
{!!Form::text('name', 'Name')->block(false)!!}
```

### Required

| Param    | Type    | Default | Description     |
| -------- | ------- | ------- | --------------- |
| \$status | boolean | true    | Required status |

```php
// Examples

// Disabling a field
{!!Form::text('name', 'Name')->required()!!}

// Disabling a fieldset
{!!Form::fieldsetOpen('User data')->required()!!}

// You can use FALSE to turn off required status
{!!Form::text('name', 'Name')->required(false)!!}
```

### AutoFill

| Param   | Type   | Default | Description       |
| ------- | ------ | ------- | ----------------- |
| \$value | string | 'on'    | autocomplte value |

see: https://html.spec.whatwg.org/multipage/forms.html#autofill

If no autocomplete value is specified on the form, html spec requires
a default value of 'on'. So, you must explicitly turn it off.

Autocomplete values will be automatically generated for fields with
single word names matching valid values (e.g. name, email, tel, organization). The
complete list is in the spec mentioned above.

```php
// Examples

// Switch off autocomplete for the form
{!!Form::open()->autocomplete('off')!!}

// Explicitly set a autocomplete value
{!!Form::text('mobile', 'Mobile Number')->autocomplete('tel')!!}

// Disable autocomplete for fields with valid names
{!!Form::text('name', 'Name')->autocomplete('off')!!}
```

### Id

| Param | Type   | Default | Description |
| ----- | ------ | ------- | ----------- |
| \$id  | string | null    | Id field    |

```php
// Example
{!!Form::text('name', 'Name')->id('user-name')!!}
```

### Id prefix

| Param    | Type   | Default | Description |
| -------- | ------ | ------- | ----------- |
| \$prefix | string | null    | Id prefix   |

```php
// Example
{!!Form::open()->idPrefix('register')!!}
```

### Multipart

| Param       | Type    | Default | Description    |
| ----------- | ------- | ------- | -------------- |
| \$multipart | boolean | true    | Multipart flag |

```php
// Examples
{!!Form::open()->multipart()!!}

// You can use FALSE to turn off multipart
{!!Form::open()->multipart(false)!!}
```

### Method

| Param    | Type   | Default | Description |
| -------- | ------ | ------- | ----------- |
| \$method | string | null    | HTTP method |

```php
// Examples
{!!Form::open()->method('get')!!}
{!!Form::open()->method('post')!!}
{!!Form::open()->method('put')!!}
{!!Form::open()->method('patch')!!}
{!!Form::open()->method('delete')!!}
```

### explicit HTTP verbs

```php
// Examples
{!!Form::open()->get()!!}
{!!Form::open()->post()!!}
{!!Form::open()->put()!!}
{!!Form::open()->patch()!!}
{!!Form::open()->delete()!!}
```

### Color

| Param   | Type   | Default | Description |
| ------- | ------ | ------- | ----------- |
| \$color | string | null    | Color name  |

```php
// Examples
{!!Form::button("Do something")->color("warning")!!}

{!!Form::button("Do something")->color("primary")!!}
```

### explicit color

```php
// Examples
{!!Form::button("Button label")->warning()!!}
{!!Form::button("Button label")->outline()!!}
{!!Form::button("Button label")->success()!!}
{!!Form::button("Button label")->danger()!!}
{!!Form::button("Button label")->secondary()!!}
{!!Form::button("Button label")->info()!!}
{!!Form::button("Button label")->light()!!}
{!!Form::button("Button label")->dark()!!}
{!!Form::button("Button label")->link()!!}
```

### Size

| Param  | Type   | Default | Description |
| ------ | ------ | ------- | ----------- |
| \$size | string | null    | Size name   |

```php
// Examples
{!!Form::button("Do something")->size("sm")!!}

{!!Form::button("Do something")->size("lg")!!}
```

### Explicit size

```php
// Examples
{!!Form::button("Button label")->sm()!!}
{!!Form::button("Button label")->lg()!!}
```

### Type

| Param  | Type   | Default | Description |
| ------ | ------ | ------- | ----------- |
| \$type | string | null    | Type field  |

```php
// Examples

// Password field
{!!Form::text('password', 'Your password')->type('password')!!}

// Number field
{!!Form::text('age', 'Your age')->type('number')!!}

// Email field
{!!Form::text('email', 'Your email')->type('email')!!}
```

### Min

| Param   | Type   | Default | Description   |
| ------- | ------ | ------- | ------------- |
| \$value | number | null    | Minimum value |

Set min attribute for input

```php
// Example
{!!Form::text('age', 'Your age')->type('number')->min(18)!!}
```

### Max

| Param   | Type   | Default | Description   |
| ------- | ------ | ------- | ------------- |
| \$value | number | null    | Minimum value |

Set max attribute for input

```php
// Example
{!!Form::text('age', 'Your age')->type('number')->max(18)!!}
```

### Name

| Param  | Type   | Default | Description |
| ------ | ------ | ------- | ----------- |
| \$name | string | null    | Input name  |

```php
// Examples
{!!Form::text('text')->name('name')!!}
```

### Label

| Param   | Type   | Default | Description |
| ------- | ------ | ------- | ----------- |
| \$label | string | null    | Input label |

```php
// Examples
{!!Form::text('age')->label('Your age')!!}
```

### Default Value

| Param   | Type  | Default | Description |
| ------- | ----- | ------- | ----------- |
| \$value | mixed | null    | Input value |

```php
// Example
{!!Form::text('name', 'Your name')->value('Maria')!!}
```

### Render

| Param    | Type   | Default | Description |
| -------- | ------ | ------- | ----------- |
| \$render | string | null    | Render name |

```php
// Examples

// Number field
{!!Form::render('text')->name('age')->label('Your age')!!}
```

### Chaining properties

Chain as many settings as a field needs

```php
// Examples

{!!Form::open()->locale('forms.user')->put()->multipart()->route('user.add')->fill($user)!!}

{!!Form::text('name', 'Name')->placeholder('Type your name')->lg()!!}

{!!Form::anchor("Link as a button")->sm()->info()->outline()!!}

{!!Form::submit('Awesome button')->id('my-btn')->disabled()->danger()->lg()!!}

{!!Form::close()!!}
```
