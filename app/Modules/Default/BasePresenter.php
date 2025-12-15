<?php

declare(strict_types=1);

namespace App\Modules\Default;

use Nette\Application\Attributes\Persistent;
use Nette\Application\UI\Presenter;

abstract class BasePresenter extends Presenter
{
    #[Persistent]
    public string $lang = 'cs';

    public function formatTemplateFiles(): array
    {
        [$file,] = parent::formatTemplateFiles();
        return [
            str_replace('.latte', '.' . $this->lang . '.latte', $file),
            $file,
        ];
    }
}