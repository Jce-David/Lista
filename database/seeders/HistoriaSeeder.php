<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Historia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class HistoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pacientes = Cliente::all();

        if ($pacientes->isEmpty()) {
            $this->command->warn('⚠️ No hay pacientes en la base de datos. Ejecuta primero ClienteSeeder.');
            return;
        }

        // Historias clínicas realistas por paciente
        $historias = [
            // Paciente 1: Ana María (35 años) - Problemas ginecológicos y control rutinario
            [
                'cliente_id' => 1,
                'fecha_consulta' => Carbon::now()->subMonths(6),
                'motivo_consulta' => 'Control ginecológico anual',
                'sintomas' => 'Ninguno específico, control de rutina',
                'diagnostico' => 'Examen ginecológico normal',
                'tratamiento' => 'Continuar con controles anuales. Vitaminas prenatales.',
                'observaciones' => 'Paciente en buen estado general. Planifica embarazo.',
                'medico_tratante' => 'Dra. Patricia Gonzáles',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 1,
                'fecha_consulta' => Carbon::now()->subMonths(2),
                'motivo_consulta' => 'Retraso menstrual',
                'sintomas' => 'Amenorrea de 6 semanas, náuseas matutinas',
                'diagnostico' => 'Embarazo de 6 semanas',
                'tratamiento' => 'Ácido fólico 400mcg/día. Control prenatal en 4 semanas.',
                'observaciones' => 'Primer embarazo. Paciente muy feliz con la noticia.',
                'medico_tratante' => 'Dra. Patricia Gonzáles',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 1,
                'fecha_consulta' => Carbon::now()->subWeeks(2),
                'motivo_consulta' => 'Control prenatal',
                'sintomas' => 'Náuseas leves, fatiga',
                'diagnostico' => 'Embarazo de 14 semanas - evolución normal',
                'tratamiento' => 'Continuar ácido fólico. Ejercicios de bajo impacto.',
                'observaciones' => 'Ecografía muestra desarrollo fetal normal. Próximo control en 4 semanas.',
                'medico_tratante' => 'Dra. Patricia Gonzáles',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],

            // Paciente 2: Luis Alberto (28 años) - Deportista con lesiones
            [
                'cliente_id' => 2,
                'fecha_consulta' => Carbon::now()->subMonths(4),
                'motivo_consulta' => 'Dolor en rodilla derecha post ejercicio',
                'sintomas' => 'Dolor e inflamación en rodilla derecha después de correr',
                'diagnostico' => 'Tendinitis rotuliana leve',
                'tratamiento' => 'Reposo relativo, hielo 15min 3x/día, ibuprofeno 400mg c/8h x 7 días',
                'observaciones' => 'Paciente deportista amateur. Retomar actividad gradualmente.',
                'medico_tratante' => 'Dr. Carlos Mendoza',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 2,
                'fecha_consulta' => Carbon::now()->subMonths(3),
                'motivo_consulta' => 'Control post tratamiento rodilla',
                'sintomas' => 'Dolor mínimo, sin inflamación',
                'diagnostico' => 'Evolución favorable de tendinitis rotuliana',
                'tratamiento' => 'Fisioterapia 2x/semana x 4 semanas. Retorno gradual al deporte.',
                'observaciones' => 'Excelente respuesta al tratamiento. Paciente motivado.',
                'medico_tratante' => 'Dr. Carlos Mendoza',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],

            // Paciente 3: Carmen Rosa (42 años) - Hipertensión
            [
                'cliente_id' => 3,
                'fecha_consulta' => Carbon::now()->subMonths(8),
                'motivo_consulta' => 'Cefalea frecuente y mareos',
                'sintomas' => 'Cefalea occipital, mareos, visión borrosa ocasional',
                'diagnostico' => 'Hipertensión arterial grado I',
                'tratamiento' => 'Enalapril 10mg/día, dieta hiposódica, ejercicio regular',
                'observaciones' => 'PA: 150/95. Antecedente familiar de HTA. Sobrepeso leve.',
                'medico_tratante' => 'Dr. Roberto Silva',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 3,
                'fecha_consulta' => Carbon::now()->subMonths(6),
                'motivo_consulta' => 'Control de hipertensión',
                'sintomas' => 'Asintomática',
                'diagnostico' => 'Hipertensión arterial controlada',
                'tratamiento' => 'Continuar enalapril 10mg/día',
                'observaciones' => 'PA: 130/85. Buena adherencia al tratamiento. Bajó 3kg.',
                'medico_tratante' => 'Dr. Roberto Silva',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 3,
                'fecha_consulta' => Carbon::now()->subMonths(3),
                'motivo_consulta' => 'Control de hipertensión',
                'sintomas' => 'Asintomática',
                'diagnostico' => 'Hipertensión arterial bien controlada',
                'tratamiento' => 'Continuar enalapril 10mg/día',
                'observaciones' => 'PA: 125/80. Excelente control. Próximo control en 6 meses.',
                'medico_tratante' => 'Dr. Roberto Silva',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],

            // Paciente 4: Roberto Carlos (65 años) - Diabetes y control geriátrico
            [
                'cliente_id' => 4,
                'fecha_consulta' => Carbon::now()->subMonths(12),
                'motivo_consulta' => 'Evaluación geriátrica integral',
                'sintomas' => 'Fatiga, poliuria, polidipsia',
                'diagnostico' => 'Diabetes mellitus tipo 2 de novo',
                'tratamiento' => 'Metformina 850mg c/12h, dieta para diabético, ejercicio',
                'observaciones' => 'Glicemia: 280mg/dl. HbA1c: 9.2%. Educación diabetológica.',
                'medico_tratante' => 'Dr. Antonio Herrera',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 4,
                'fecha_consulta' => Carbon::now()->subMonths(9),
                'motivo_consulta' => 'Control diabetológico',
                'sintomas' => 'Asintomático',
                'diagnostico' => 'Diabetes mellitus tipo 2 en tratamiento',
                'tratamiento' => 'Ajustar metformina a 850mg c/8h',
                'observaciones' => 'Glicemia: 180mg/dl. HbA1c: 7.8%. Mejora notable.',
                'medico_tratante' => 'Dr. Antonio Herrera',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 4,
                'fecha_consulta' => Carbon::now()->subMonths(6),
                'motivo_consulta' => 'Control diabetológico',
                'sintomas' => 'Asintomático',
                'diagnostico' => 'Diabetes mellitus tipo 2 controlada',
                'tratamiento' => 'Continuar metformina 850mg c/8h',
                'observaciones' => 'Glicemia: 140mg/dl. HbA1c: 6.8%. Excelente control.',
                'medico_tratante' => 'Dr. Antonio Herrera',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],

            // Paciente 5: María Elena (31 años) - Ansiedad y depresión
            [
                'cliente_id' => 5,
                'fecha_consulta' => Carbon::now()->subMonths(5),
                'motivo_consulta' => 'Ansiedad y dificultades para dormir',
                'sintomas' => 'Ansiedad, insomnio, palpitaciones, preocupación excesiva',
                'diagnostico' => 'Trastorno de ansiedad generalizada',
                'tratamiento' => 'Sertralina 50mg/día, terapia psicológica, técnicas de relajación',
                'observaciones' => 'Estrés laboral alto. Deriva a psicología.',
                'medico_tratante' => 'Dra. Carmen López',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 5,
                'fecha_consulta' => Carbon::now()->subMonths(3),
                'motivo_consulta' => 'Control psiquiátrico',
                'sintomas' => 'Mejoría de ansiedad, sueño reparador',
                'diagnostico' => 'Trastorno de ansiedad en tratamiento - evolución favorable',
                'tratamiento' => 'Continuar sertralina 50mg/día, continuar terapia',
                'observaciones' => 'Paciente refiere 70% de mejoría. Muy comprometida con tratamiento.',
                'medico_tratante' => 'Dra. Carmen López',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],

            // Paciente 6: José Antonio (19 años) - Consulta dermatológica
            [
                'cliente_id' => 6,
                'fecha_consulta' => Carbon::now()->subMonths(3),
                'motivo_consulta' => 'Acné facial severo',
                'sintomas' => 'Lesiones inflamatorias en cara, autoestima baja',
                'diagnostico' => 'Acné vulgar grado III',
                'tratamiento' => 'Isotretinoína 20mg/día, protector solar, cuidados faciales',
                'observaciones' => 'Paciente adolescente. Explicar efectos adversos y seguimiento.',
                'medico_tratante' => 'Dr. Miguel Torres',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],

            // Paciente 7: Sofía Isabella (8 años) - Control pediátrico
            [
                'cliente_id' => 7,
                'fecha_consulta' => Carbon::now()->subMonths(6),
                'motivo_consulta' => 'Control de niño sano',
                'sintomas' => 'Ninguno',
                'diagnostico' => 'Niña sana, desarrollo acorde a edad',
                'tratamiento' => 'Vacunas al día, continuar alimentación balanceada',
                'observaciones' => 'Peso: 25kg, Talla: 125cm. Desarrollo psicomotor normal.',
                'medico_tratante' => 'Dra. Elena Vásquez',
                'tipo_consulta' => 'control',
                'estado' => 'activa',
            ],
            [
                'cliente_id' => 7,
                'fecha_consulta' => Carbon::now()->subWeeks(3),
                'motivo_consulta' => 'Fiebre y dolor de garganta',
                'sintomas' => 'Fiebre 38.5°C, odinofagia, malestar general',
                'diagnostico' => 'Faringoamigdalitis viral',
                'tratamiento' => 'Paracetamol 10mg/kg c/6h, abundantes líquidos, reposo',
                'observaciones' => 'Síntomas de 2 días. Test rápido estreptococo negativo.',
                'medico_tratante' => 'Dra. Elena Vásquez',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],

            // Paciente 8: Diego Fernando (52 años) - Gastritis
            [
                'cliente_id' => 8,
                'fecha_consulta' => Carbon::now()->subMonths(4),
                'motivo_consulta' => 'Dolor epigástrico y acidez',
                'sintomas' => 'Dolor en boca del estómago, acidez, sensación de llenura',
                'diagnostico' => 'Gastritis crónica asociada a H. pylori',
                'tratamiento' => 'Terapia triple: omeprazol + amoxicilina + claritromicina x 14 días',
                'observaciones' => 'Test H. pylori positivo. Evitar irritantes, comidas pequeñas.',
                'medico_tratante' => 'Dr. Fernando Ruiz',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],

            // Paciente 9: Lucía Fernanda (73 años) - Múltiples comorbilidades
            [
                'cliente_id' => 9,
                'fecha_consulta' => Carbon::now()->subMonths(2),
                'motivo_consulta' => 'Evaluación geriátrica integral',
                'sintomas' => 'Fatiga, dolor articular, olvidos frecuentes',
                'diagnostico' => 'Síndrome geriátrico: osteoartritis, deterioro cognitivo leve',
                'tratamiento' => 'Paracetamol 500mg c/8h PRN, ejercicios cognitivos, fisioterapia',
                'observaciones' => 'Paciente funcional. Vive con familia. Requiere seguimiento estrecho.',
                'medico_tratante' => 'Dr. Antonio Herrera',
                'tipo_consulta' => 'consulta',
                'estado' => 'activa',
            ],
        ];

        foreach ($historias as $historia) {
            if ($pacientes->where('id', $historia['cliente_id'])->first()) {
                Historia::create($historia);
            }
        }

        $this->command->info('✅ Se crearon ' . count($historias) . ' registros de historia clínica exitosamente.');
    }
}
