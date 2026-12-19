<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'Firstname' => 'Имя',
    'Register' => 'Регистрация',
    'Log in' => 'Войти',
    'after_or_equal' => 'В поле «:attribute» должна быть дата не ранее :date.',
    'alpha_dash' => 'Поле «:attribute» может содержать только латинские буквы, цифры, дефис и нижнее подчёркивание.',
    'confirmed' => 'Поле «:attribute» не совпадает с подтверждением.',
    'email' => 'Поле «:attribute» должно быть действительным электронным адресом.',
    'exists' => 'Выберите значение из списка в поле «:attribute».',
    'in' => 'Выберите значение из списка в поле «:attribute».',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'max' => [
        'numeric' => 'Поле «:attribute» не больше :max.',
        'string' => 'Поле «:attribute» не длиннее :max символов.',
    ],
    'min' => [
        'numeric' => 'Поле «:attribute» не меньше :min.',
        'string' => 'Поле «:attribute» не короче :min символов.',
    ],
    'regex' => 'Поле «:attribute» имеет неверный формат.',
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'string' => 'Поле «:attribute» должно быть строкой.',
    'unique' => 'Такое значение поля «:attribute» уже занято.',

    'custom' => [
        'date' => ['after_or_equal' => 'Дата ремонта не может быть в прошлом.'],
        'inventory' => ['regex' => 'Инвентарный номер состоит из 6 цифр.'],
    ],

    'attributes' => [
        'lastname' => 'Фамилия',
        'firstname' => 'Имя',
        'middlename' => 'Отчество',
        'tel' => 'Телефон',
        'email' => 'Email',
        'login' => 'Логин',
        'password' => 'Пароль',
        'workshop' => 'Цех',
        'equipment' => 'Оборудование',
        'inventory' => 'Инвентарный номер',
        'priority' => 'Приоритет',
        'date' => 'Желаемая дата ремонта',
        'description' => 'Описание неисправности',
    ],

];
