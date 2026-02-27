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
    private $entityManager;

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

        $conn = $this->entityManager->getConnection();
        $sql = "
            SELECT 
                f.name as factory_name,
                COALESCE(SUM(c.price), 0) as total_price,
                COUNT(c.id) as cars_count,
                COALESCE(AVG(c.price), 0) as average_price
            FROM factory f
            LEFT JOIN car c ON f.id = c.factory_id
            GROUP BY f.id, f.name
            ORDER BY f.name
        ";
        
        $stmt = $conn->executeQuery($sql);
        $factories = $stmt->fetchAllAssociative();

        $io->title('СТАТИСТИКА ПО ЗАВОДАМ');

        $headers = ['Завод', 'Общая стоимость (руб)', 'Количество машин', 'Средняя цена (руб)'];
        $rows = [];

        foreach ($factories as $factory) {
            $rows[] = [
                $factory['factory_name'],
                number_format($factory['total_price'], 2, '.', ' '),
                $factory['cars_count'],
                number_format($factory['average_price'], 2, '.', ' ')
            ];
        }

        $io->table($headers, $rows);

        $sql_total = "
            SELECT 
                COALESCE(SUM(c.price), 0) as total_sum,
                COUNT(c.id) as total_count,
                COALESCE(AVG(c.price), 0) as total_avg
            FROM factory f
            LEFT JOIN car c ON f.id = c.factory_id
        ";
        
        $stmt_total = $conn->executeQuery($sql_total);
        $total = $stmt_total->fetchAssociative();

        $io->section('ОБЩАЯ СТАТИСТИКА');
        $io->text([
            'Общая стоимость всех машин: ' . number_format($total['total_sum'], 2, '.', ' ') . ' руб',
            'Всего машин: ' . $total['total_count'],
            'Средняя цена по всем заводам: ' . number_format($total['total_avg'], 2, '.', ' ') . ' руб',
        ]);

        $answer = $io->ask('Нажмите Enter для продолжения', 'Продолжить');
        
        if ($answer) {
            $io->text('Команда выполнена');
        }

        return Command::SUCCESS;
    }
}