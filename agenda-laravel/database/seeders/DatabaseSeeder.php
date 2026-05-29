<?php

namespace Database\Seeders;

use App\Models\Compromisso;
use Illuminate\Database\Seeder;

/**
 * Popula a tabela com os 3 compromissos do compromissos.json original.
 * Execute: php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $compromissos = [
            [
                'titulo'     => 'Reunião de planejamento',
                'descricao'  => 'Reunião semanal com a equipe para alinhar metas e tarefas.',
                'data'       => '2026-04-15',
                'horario'    => '09:00',
                'categoria'  => 'trabalho',
                'created_at' => '2026-04-09 10:00:00',
                'updated_at' => '2026-04-09 10:00:00',
            ],
            [
                'titulo'     => 'Consulta médica',
                'descricao'  => 'Consulta de rotina com o clínico geral.',
                'data'       => '2026-04-18',
                'horario'    => '14:30',
                'categoria'  => 'saude',
                'created_at' => '2026-04-09 10:05:00',
                'updated_at' => '2026-04-09 10:05:00',
            ],
            [
                'titulo'     => 'Aniversário da Maria',
                'descricao'  => 'Não esquecer de ligar e comprar presente!',
                'data'       => '2026-04-20',
                'horario'    => '00:00',
                'categoria'  => 'pessoal',
                'created_at' => '2026-04-09 10:10:00',
                'updated_at' => '2026-04-09 10:10:00',
            ],
        ];

        foreach ($compromissos as $dados) {
            Compromisso::create($dados);
        }

        $this->command->info('✅ 3 compromissos inseridos com sucesso.');
    }
}
