<?php

namespace App\DataFixtures;

use App\Entity\Factory;
use App\Entity\Car;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $factory1 = new Factory();
        $factory1->setName('АвтоВАЗ');
        $manager->persist($factory1);

        $factory2 = new Factory();
        $factory2->setName('ГАЗ');
        $manager->persist($factory2);

        $factory3 = new Factory();
        $factory3->setName('КамАЗ');
        $manager->persist($factory3);

        $factory4 = new Factory();
        $factory4->setName('Пустой завод');
        $manager->persist($factory4);

        $cars = [
            ['Lada Vesta', 1200000, $factory1],
            ['Lada Granta', 800000, $factory1],
            ['Lada Niva', 950000, $factory1],
            ['Gazelle Next', 2100000, $factory2],
            ['Sobol', 1800000, $factory2],
            ['KamAZ 54901', 8500000, $factory3],
        ];

        foreach ($cars as $carData) {
            $car = new Car();
            $car->setName($carData[0]);
            $car->setPrice($carData[1]);
            $car->setFactory($carData[2]);
            $manager->persist($car);
        }

        $manager->flush();
    }
}
