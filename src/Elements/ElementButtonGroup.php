<?php

namespace Antlion\ElementButtonGroup\Elements;

use DNADesign\Elemental\Models\BaseElement;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\ToggleCompositeField;
use SilverStripe\LinkField\Form\MultiLinkField;
use SilverStripe\LinkField\Models\Link;

/**
 * @property string $Alignment
 * @property string $Size
 */
class ElementButtonGroup extends BaseElement
{
    private static string $table_name = 'ElementButtonGroup';
    private static string $singular_name = 'Button Group';
    private static string $plural_name = 'Button Groups';
    private static string $description = 'A group of buttons';
    private static string $icon = 'font-icon-button';

    private static array $db = [
        'Alignment'   => "Enum('align-left,align-center,align-right,align-spaced','align-left')",
        'Size'        => "Enum('tiny,small,medium,large','medium')",
    ];

    private static array $has_many = [
        'Links' => Link::class . '.Owner',
    ];

    private static array $owns = [
        'Links',
    ];

    private static array $cascade_deletes = [
        'Links',
    ];

    private static array $cascade_duplicates = [
        'Links',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();

        $fields->removeByName(['Alignment','Size','Links']);

        $fields->addFieldToTab(
            'Root.Main',
            MultiLinkField::create('Links', 'Buttons')
        );

        $fields->addFieldToTab('Root.Main', ToggleCompositeField::create(
            'AppearanceGroup',
            'Appearance',
            [
                
                DropdownField::create('Alignment', 'Item alignment', [
                    'align-left'   => 'Left',
                    'align-center' => 'Center',
                    'align-right'  => 'Right',
                    'align-spaced' => 'Spaced',
                ]),

                DropdownField::create('Size', 'Size', [
                    'tiny'   => 'Tiny',
                    'small'  => 'Small',
                    'medium' => 'Medium',
                    'large'  => 'Large',
                ]),
            ]
        ));

        return $fields;
    }

    public function ButtonGroupClasses(): string
    {
        return trim(implode(' ', [
            $this->Alignment ?: 'align-left',
            $this->Size      ?: 'medium',
        ]));
    }

    public function getSummary(): string
    {
        $count = $this->Links()->Count();
        return $count ? "{$count} button(s)" : 'No buttons';
    }

    public function getType(): string
    {
        return 'Button Group';
    }
}
