<?php

namespace ErnestDefoe\Rubric\Api\Controller;

use ErnestDefoe\Rubric\Prefix;
use Psr\Http\Message\ServerRequestInterface;

class UpdatePrefixController extends AbstractPrefixController
{
    protected function act(ServerRequestInterface $request): void
    {
        $prefix = Prefix::query()->findOrFail($this->routeId($request));
        $this->fill($prefix, (array) $request->getParsedBody());
        $prefix->save();
    }
}
