<?php

namespace App\Block\Controller;

use App\Block\Entity\Block;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use App\Block\Enum\BlockVisibility;

class BlockCrudController extends AbstractCrudController
{
    #[\Override]
    public static function getEntityFqcn(): string
    {
        return Block::class;
    }


    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id', 'ID')->hideOnForm(),
            IntegerField::new('position'),
            TextField::new('title'),
            TextField::new('type'),
            TextField::new('groupName'),
            ChoiceField::new('visibility', 'Видимость')->setChoices(BlockVisibility::cases()),
            TextEditorField::new('content')->setRequired(false)->setFormTypeOption('empty_data', ''),
            BooleanField::new('isEnabled'),
        ];
    }
}
