<?php

class airForce{

    public $runaway = "aircraft carrier \n";
    public $base = "area 51 \n";

    public function craft(){
        echo "ready to fight \n";
    }
}

class naval extends airForce{

    public function navalCraft(){
        echo "preparing \n";
    }
}

class delta extends airForce{
    public function craft(){
        echo "stand by";
    }
}

$stage1 = new airForce();
$stage1->craft();
 echo "$stage1->runaway";

$stage2 = new naval();
$stage2->navalCraft();
$stage2->craft();
echo "$stage2->runaway";

$stage3 = new delta();
echo $stage3->base;
$stage3->craft();
