<?php

namespace UPJV;

class UPJVMesDates
{
    public function demain(): string
    {
        $date = new \DateTime('tomorrow');

        return json_encode([
            'demain' => $date->format('d-m-Y')
        ]);
    }
}
