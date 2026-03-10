<?php

namespace App\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class FactoryStatsCommand extends Command
{
    protected static $defaultName = 'app:factory:stats';

    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
    }

    protected function configure(): void
    {
        $this->setDescription('Показать статистику по заводам');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $connection = $this->entityManager->getConnection();
        $sql = "
            SELECT 
                f.name as factoryName,
                COALESCE(SUM(c.price), 0) as totalPrice,
                COUNT(c.id) as carsCount,
                COALESCE(AVG(c.price), 0) as averagePrice
            FROM factory f
            LEFT JOIN car c ON f.id = c.factory_id
            GROUP BY f.id, f.name
            ORDER BY f.name
        ";

        $statement = $connection->executeQuery($sql);
        $factories = $statement->fetchAllAssociative();

        $io->title('СТАТИСТИКА ПО ЗАВОДАМ');

        $headers = ['Завод', 'Общая стоимость (руб)', 'Количество машин', 'Средняя цена (руб)'];
        $rows = [];

        foreach ($factories as $factory) {
            $rows[] = [
                $factory['factoryName'],
                number_format($factory['totalPrice'], 2, '.', ' '),
                $factory['carsCount'],
                number_format($factory['averagePrice'], 2, '.', ' ')
            ];
        }

        $io->table($headers, $rows);

        $sqlTotal = "
            SELECT 
                COALESCE(SUM(c.price), 0) as totalSum,
                COUNT(c.id) as totalCount,
                COALESCE(AVG(c.price), 0) as totalAverage
            FROM factory f
            LEFT JOIN car c ON f.id = c.factory_id
        ";

        $statementTotal = $connection->executeQuery($sqlTotal);
        $total = $statementTotal->fetchAssociative();

        $io->section('ОБЩАЯ СТАТИСТИКА');
        $io->listing([
            'Общая стоимость: ' . number_format($total['totalSum'], 2, '.', ' ') . ' руб',
            'Всего машин: ' . $total['totalCount'],
            'Средняя цена: ' . number_format($total['totalAverage'], 2, '.', ' ') . ' руб',
        ]);

        $io->text('Обработка завершена');
        $io->progressStart(3);

        for ($i = 0; $i < 3; $i++) {
            usleep(100000);
            $io->progressAdvance();
        }

        $io->progressFinish();

        return Command::SUCCESS;
    }
}
