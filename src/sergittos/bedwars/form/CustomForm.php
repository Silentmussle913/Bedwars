<?php

declare(strict_types=1);


namespace sergittos\bedwars\form;


use sergittos\bedwars\libs\_98ecb548f4f27459\dresnite\EasyUI\element\Dropdown;
use sergittos\bedwars\libs\_98ecb548f4f27459\dresnite\EasyUI\element\Option;
use sergittos\bedwars\libs\_98ecb548f4f27459\dresnite\EasyUI\variant\CustomForm as EasyUICustomForm;
use sergittos\bedwars\utils\GameUtils;

class CustomForm extends EasyUICustomForm {

    protected function addSelectModeDropdown(): void {
        $dropdown = new Dropdown("Select the mode:");
        foreach([1, 2, 4] as $players_per_team) {
            $dropdown->addOption(new Option((string) $players_per_team, GameUtils::getMode($players_per_team)));
        }
        $this->addElement("players_per_team", $dropdown);
    }

}