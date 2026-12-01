<?php

namespace ErnestDefoe\Rubric;

use Flarum\Foundation\AbstractServiceProvider;

class RubricServiceProvider extends AbstractServiceProvider
{
    public function register(): void
    {
        // One instance per request, so the list is read from the database once
        // however many places ask for it.
        $this->container->singleton(PrefixRepository::class);

        // The namespace was Ernestdefoe\Rubric\ (lower-case d) until this release: an extension that still
        // resolves these by that spelling gets the same shared instance (container keys are case-sensitive).
        foreach ([PrefixRepository::class] as $abstract) {
            $this->container->alias($abstract, 'Ernestdefoe'.substr($abstract, 11)); // standards-ok: compat spelling
        }
    }
}
