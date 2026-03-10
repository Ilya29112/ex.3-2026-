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
        // Создаем заводы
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

        // Создаем машины
        $car1 = new Car();
        $car1->setName('Lada Vesta');
        $car1->setPrice(1200000);
        $car1->setFactory($factory1);
        $manager->persist($car1);

        $car2 = new Car();
        $car2->setName('Lada Granta');
        $car2->setPrice(800000);
        $car2->setFactory($factory1);
        $manager->persist($car2);

        $car3 = new Car();
        $car3->setName('Lada Niva');
        $car3->setPrice(950000);
        $car3->setFactory($factory1);
        $manager->persist($car3);

        $car4 = new Car();
        $car4->setName('Gazelle Next');
        $car4->setPrice(2100000);
        $car4->setFactory($factory2);
        $manager->persist($car4);

        $car5 = new Car();
        $car5->setName('Sobol');
        $car5->setPrice(1800000);
        $car5->setFactory($factory2);
        $manager->persist($car5);

        $car6 = new Car();
        $car6->setName('KamAZ 54901');
        $car6->setPrice(8500000);
        $car6->setFactory($factory3);
        $manager->persist($car6);

        $manager->flush();
    }
}
