<?php

declare(strict_types=1);

namespace App\Modules\Default;

use Nette\Utils\Finder;

class ChemistryPresenter extends BasePresenter
{
    public function renderDefault(): void
    {
        $directory = __DIR__ . '/../../../www/assets/chemistry';
        $files = [];

        foreach (Finder::findFiles('*.pdf')->in($directory) as $file) {
            $files[] = $file->getBasename();
        }

        sort($files);
        $this->template->files = $files;
    }
}
