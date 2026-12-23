<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Category',
        'plural' => 'Categories',
        'group' => 'Content',
        'sort' => 21,
        'icon' => 'heroicon-o-tag',
        'label' => 'Categories',
    ],
    'show' => [
        'title' => 'Articles of category ',
    ],
    'fields' => [
        'icon' => [
            'label' => 'Icon',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'image' => [
            'label' => 'Image',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'description' => [
            'label' => 'Description',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'parent_id' => [
            'label' => 'Parent item',
            'description' => '',
            'placeholder' => '',
            'helper_text' => '',
        ],
        'slug' => [
            'label' => 'Address (slug)',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'title' => [
            'label' => 'Title',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'parent' => [
            'title' => [
                'label' => 'Title',
            ],
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'New',
        ],
        'activeLocale' => [
            'label' => 'Language',
        ],
        'logout' => [
            'tooltip' => '',
            'icon' => 'logout',
            'label' => 'Log out',
        ],
        'applyFilters' => [
            'label' => 'Apply filters',
        ],
        'resetFilters' => [
            'label' => 'Reset filters',
        ],
        'openFilters' => [
            'label' => 'Filters',
        ],
        'applyTableColumnManager' => [
            'label' => 'Apply columns',
        ],
        'openColumnManager' => [
            'label' => 'Choose columns',
        ],
        'resetColumnManager' => [
            'label' => 'Reset columns',
        ],
        'reorderRecords' => [
            'label' => 'Reorder',
        ],
        'profile' => [
            'label' => 'Profile',
        ],
        'createAnother' => [
            'label' => 'Create & create another',
        ],
        'cancel' => [
            'label' => 'Cancel',
        ],
    ],
];
