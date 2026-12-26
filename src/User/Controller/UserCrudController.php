<?php

namespace App\User\Controller;

use App\User\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;

class UserCrudController extends AbstractCrudController
{
    #[\Override]
    public static function getEntityFqcn(): string
    {
        return User::class;
    }


    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id', 'ID')->hideOnForm(),
            TextField::new('email'),
            ChoiceField::new('roles', 'Роли')
                ->setChoices([
                    'Пользователь' => 'ROLE_USER',
                    'Редактор' => 'ROLE_EDITOR',
                    'Модератор' => 'ROLE_MODERATOR',
                    'Администратор' => 'ROLE_ADMIN',
                ])
                ->allowMultipleChoices()
                ->renderExpanded()
                ->renderAsBadges([
                    'ROLE_ADMIN' => 'danger',
                    'ROLE_MODERATOR' => 'warning',
                    'ROLE_EDITOR' => 'info',
                    'ROLE_USER' => 'secondary',
                ])
        ];
    }
}
