<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Event;
use App\Models\Instructor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Услуги
        $services = [
            ['name' => 'Разовое занятие', 'description' => 'Индивидуальное занятие с инструктором', 'price' => 2500, 'duration' => '1 час', 'category' => 'Занятия', 'is_active' => true],
            ['name' => 'Абонемент на 5 занятий', 'description' => 'Экономия 15%', 'price' => 10625, 'duration' => '5 занятий', 'category' => 'Абонементы', 'is_active' => true],
            ['name' => 'Абонемент на 10 занятий', 'description' => 'Экономия 20%', 'price' => 20000, 'duration' => '10 занятий', 'category' => 'Абонементы', 'is_active' => true],
            ['name' => 'Фотосессия с лошадьми', 'description' => 'Профессиональная фотосессия', 'price' => 5000, 'duration' => '2 часа', 'category' => 'Дополнительно', 'is_active' => true],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Мероприятия
        $events = [
            ['title' => 'Открытый турнир по конкуру', 'description' => 'Ежегодный турнир по конкуру', 'event_date' => '2025-06-15 10:00:00', 'location' => 'Конный клуб', 'max_participants' => 50],
            ['title' => 'Мастер-класс с известным тренером', 'description' => 'Занятие с приглашенным специалистом', 'event_date' => '2025-05-20 14:00:00', 'location' => 'Манеж', 'max_participants' => 20],
            ['title' => 'День открытых дверей', 'description' => 'Бесплатные экскурсии и пробные занятия', 'event_date' => '2025-04-10 11:00:00', 'location' => 'Весь клуб', 'max_participants' => 100],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        // Инструкторы
        $instructors = [
            ['name' => 'Анна Петрова', 'position' => 'Старший инструктор', 'bio' => 'Мастер спорта по конкуру', 'email' => 'anna@horseclub.ru', 'experience_years' => 10],
            ['name' => 'Иван Сидоров', 'position' => 'Инструктор', 'bio' => 'Специалист по выездке', 'email' => 'ivan@horseclub.ru', 'experience_years' => 7],
            ['name' => 'Мария Иванова', 'position' => 'Инструктор для детей', 'bio' => 'Опыт работы с детьми 8 лет', 'email' => 'maria@horseclub.ru', 'experience_years' => 8],
        ];

        foreach ($instructors as $instructor) {
            Instructor::create($instructor);
        }
    }
}
