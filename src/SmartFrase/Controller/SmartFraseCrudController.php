<?php

namespace App\SmartFrase\Controller;

use App\SmartFrase\Entity\SmartFrase;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SmartFraseCrudController extends AbstractCrudController
{
    #[\Override]
    public static function getEntityFqcn(): string
    {
        return SmartFrase::class;
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        return [
            TextEditorField::new('text'),
            TextField::new('author'),
        ];
    }
}
