<?php

declare(strict_types=1);

use Arkitect\ClassSet;
use Arkitect\CLI\Config;
use Arkitect\Expression\ForClasses\DependsOnlyOnTheseNamespaces;
use Arkitect\Expression\ForClasses\HaveNameMatching;
use Arkitect\Expression\ForClasses\IsFinal;
use Arkitect\Expression\ForClasses\IsInterface;
use Arkitect\Expression\ForClasses\IsReadonly;
use Arkitect\Expression\ForClasses\ResideInOneOfTheseNamespaces;
use Arkitect\Rules\Rule;

// The layers of src/: Domain <- Application <- Infrastructure. A layer depends only on the layers on its left.
return static function (Config $config): void {
    $src = ClassSet::fromDir(__DIR__ . '/src');

    $rules = [];

    // The entities keep their Doctrine mapping in attributes, which do nothing without Doctrine.
    // Symfony Uid gives their ids.
    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Domain'))
        ->should(new DependsOnlyOnTheseNamespaces(['App\Domain', 'Doctrine\ORM\Mapping', 'Symfony\Component\Uid']))
        ->because('the domain depends neither on the application, nor on the infrastructure, nor on a framework');

    // The payload DTOs map the request with the attributes of the Serializer and the Validator.
    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Application'))
        ->should(new DependsOnlyOnTheseNamespaces([
            'App\Application',
            'App\Domain',
            'Psr\Log',
            'Symfony\Component\Serializer\Attribute',
            'Symfony\Component\Validator\Constraints',
        ]))
        ->because('the application reaches the infrastructure only through the interfaces of the domain and of Application\Contract');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Domain\Repository'))
        ->should(new IsInterface())
        ->because('the infrastructure implements the repositories');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Application\Contract'))
        ->should(new IsInterface())
        ->because('the infrastructure implements the contracts');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Domain\Repository', 'App\Application\Contract'))
        ->should(new HaveNameMatching('*Interface'))
        ->because('it is the naming convention');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Application\Query'))
        ->should(new HaveNameMatching('*Query'))
        ->because('a query is a message for the handler of the same name');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Application\Command'))
        ->should(new HaveNameMatching('*Command'))
        ->because('a command is a message for the handler of the same name');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Application\Handler'))
        ->should(new HaveNameMatching('*Handler'))
        ->because('a handler answers the query or the command of the same name');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Application\DTO'))
        ->should(new HaveNameMatching('*DTO'))
        ->because('it is the naming convention');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Infrastructure\Http\Controller'))
        ->should(new HaveNameMatching('*Action'))
        ->because('a controller handles one route, in __invoke()');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Infrastructure\Persistence\Doctrine\Repository'))
        ->should(new HaveNameMatching('Doctrine*Repository'))
        ->because('it is the naming convention');

    foreach ([new IsFinal(), new IsReadonly()] as $expression) {
        $rules[] = Rule::allClasses()
            ->that(new ResideInOneOfTheseNamespaces(
                'App\Application\Command',
                'App\Application\Query',
                'App\Application\Handler',
                'App\Application\DTO',
                'App\Infrastructure\Http\Controller',
                'App\Infrastructure\Persistence\Doctrine\Repository',
            ))
            ->should($expression)
            ->because('these classes have no state that changes');
    }

    $config->add($src, ...$rules);
};
