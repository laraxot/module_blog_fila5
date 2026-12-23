<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Banner',
        'plural' => 'Banners',
        'group' => 'Content',
        'sort' => 28,
        'icon' => 'heroicon-o-rectangle-stack',
        'label' => 'Banner',
    ],
    'fields' => [
        'id' => 'Id',
        'title' => 'Title',
        'category' => [
            'title' => 'Matched category',
        ],
        'image' => 'Image',
        'file' => [
            'label' => 'File',
        ],
        'fileContent' => [
            'label' => 'File Content',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create',
        ],
        'import' => [
            'label' => 'Import',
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
        'logout' => [
            'label' => 'Log out',
        ],
        'createAnother' => [
            'label' => 'Create & create another',
        ],
        'cancel' => [
            'label' => 'Cancel',
        ],
    ],
];
