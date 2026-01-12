<?php

use Framework\UiScaffold\Runtime\DatatableComponent;
use Framework\UiScaffold\Runtime\InputComponent;
use Framework\UiScaffold\Runtime\TextareaComponent;
use Framework\UiScaffold\Runtime\SelectComponent;
use Framework\UiScaffold\Runtime\CheckboxComponent;
use Framework\UiScaffold\Runtime\ButtonComponent;
use Framework\UiScaffold\Runtime\FormComponent;
use Framework\UiScaffold\Runtime\AlertComponent;
use Framework\UiScaffold\Runtime\ModalComponent;

function row() { return new \Framework\UiScaffold\Runtime\RowComponent(); }
/*
|--------------------------------------------------------------------------
| Datatable
|--------------------------------------------------------------------------
*/
if (! function_exists('datatable')) {
    function datatable(string $name): DatatableComponent {
        return new DatatableComponent($name);
    }
}

/*
|--------------------------------------------------------------------------
| Fields
|--------------------------------------------------------------------------
*/
if (! function_exists('input')) {
    function input(string $name): InputComponent {
        return new InputComponent($name);
    }
}

if (! function_exists('textarea')) {
    function textarea(string $name): TextareaComponent {
        return new TextareaComponent($name);
    }
}

if (! function_exists('select')) {
    function select(string $name): SelectComponent {
        return new SelectComponent($name);
    }
}

if (! function_exists('checkbox')) {
    function checkbox(string $name, string $label): CheckboxComponent {
        return new CheckboxComponent($name, $label);
    }
}

/*
|--------------------------------------------------------------------------
| Actions
|--------------------------------------------------------------------------
*/
if (! function_exists('button')) {
    function button(string $label): ButtonComponent {
        return new ButtonComponent($label);
    }
}

/*
|--------------------------------------------------------------------------
| Containers
|--------------------------------------------------------------------------
*/
if (! function_exists('form')) {
    function form(string $action): FormComponent {
        return new FormComponent($action);
    }
}

if (! function_exists('alert')) {
    function alert(string $text): AlertComponent {
        return new AlertComponent($text);
    }
}

if (! function_exists('modal')) {
    function modal(string $title): ModalComponent {
        return new ModalComponent($title);
    }
}
