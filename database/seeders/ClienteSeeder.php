<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pacientes = [
            [
                'nombre' => 'Ana María Rodríguez Pérez',
                'email' => 'ana.rodriguez@email.com',
                'telefono' => '+51987654321',
                'dni' => '12345678',
                'fecha_nacimiento' => Carbon::now()->subYears(35)->subMonths(3),
                'direccion' => 'Av. Los Olivos 123, San Isidro, Lima',
                'contacto_emergencia' => 'Carlos Rodríguez (esposo) - 987654322',
                'activo' => true,
            ],
            [
                'nombre' => 'Luis Alberto Mendoza Silva',
                'email' => 'luis.mendoza@email.com',
                'telefono' => '+51976543210',
                'dni' => '23456789',
                'fecha_nacimiento' => Carbon::now()->subYears(28)->subMonths(7),
                'direccion' => 'Jr. Las Flores 456, Miraflores, Lima',
                'contacto_emergencia' => 'María Mendoza (madre) - 976543211',
                'activo' => true,
            ],
            [
                'nombre' => 'Carmen Rosa Torres Vega',
                'email' => 'carmen.torres@email.com',
                'telefono' => '+51965432109',
                'dni' => '34567890',
                'fecha_nacimiento' => Carbon::now()->subYears(42)->subMonths(11),
                'direccion' => 'Calle San Martín 789, Surco, Lima',
                'contacto_emergencia' => 'José Torres (hermano) - 965432110',
                'activo' => true,
            ],
            [
                'nombre' => 'Roberto Carlos Díaz Morales',
                'email' => 'roberto.diaz@email.com',
                'telefono' => '+51954321098',
                'dni' => '45678901',
                'fecha_nacimiento' => Carbon::now()->subYears(65)->subMonths(2),
                'direccion' => 'Av. Universitaria 234, Los Olivos, Lima',
                'contacto_emergencia' => 'Sofía Díaz (hija) - 954321099',
                'activo' => true,
            ],
            [
                'nombre' => 'María Elena Vásquez Castro',
                'email' => 'maria.vasquez@email.com',
                'telefono' => '+51943210987',
                'dni' => '56789012',
                'fecha_nacimiento' => Carbon::now()->subYears(31)->subMonths(5),
                'direccion' => 'Jr. Independencia 567, Breña, Lima',
                'contacto_emergencia' => 'Pedro Vásquez (padre) - 943210988',
                'activo' => true,
            ],
            [
                'nombre' => 'José Antonio Herrera López',
                'email' => 'jose.herrera@email.com',
                'telefono' => '+51932109876',
                'dni' => '67890123',
                'fecha_nacimiento' => Carbon::now()->subYears(19)->subMonths(8),
                'direccion' => 'Av. Brasil 890, Magdalena, Lima',
                'contacto_emergencia' => 'Rosa Herrera (madre) - 932109877',
                'activo' => true,
            ],
            [
                'nombre' => 'Sofía Isabella Campos Ruiz',
                'email' => 'sofia.campos@email.com',
                'telefono' => '+51921098765',
                'dni' => '78901234',
                'fecha_nacimiento' => Carbon::now()->subYears(8)->subMonths(4),
                'direccion' => 'Calle Los Pinos 345, San Borja, Lima',
                'contacto_emergencia' => 'Andrea Ruiz (madre) - 921098766',
                'activo' => true,
            ],
            [
                'nombre' => 'Diego Fernando Quispe Mamani',
                'email' => 'diego.quispe@email.com',
                'telefono' => '+51910987654',
                'dni' => '89012345',
                'fecha_nacimiento' => Carbon::now()->subYears(52)->subMonths(9),
                'direccion' => 'Jr. Huancavelica 678, Cercado de Lima',
                'contacto_emergencia' => 'Elena Quispe (esposa) - 910987655',
                'activo' => true,
            ],
            [
                'nombre' => 'Lucía Fernanda Moreno Gutiérrez',
                'email' => 'lucia.moreno@email.com',
                'telefono' => '+51900876543',
                'dni' => '90123456',
                'fecha_nacimiento' => Carbon::now()->subYears(73)->subMonths(1),
                'direccion' => 'Av. Arequipa 123, Lince, Lima',
                'contacto_emergencia' => 'Carlos Moreno (hijo) - 900876544',
                'activo' => true,
            ],
            [
                'nombre' => 'Miguel Ángel Ramos Flores',
                'email' => 'miguel.ramos@email.com',
                'telefono' => '+51890765432',
                'dni' => '01234567',
                'fecha_nacimiento' => Carbon::now()->subYears(45)->subMonths(6),
                'direccion' => 'Calle Tacna 456, Callao',
                'contacto_emergencia' => 'Patricia Ramos (esposa) - 890765433',
                'activo' => false, // Paciente inactivo
            ],
        ];

        foreach ($pacientes as $paciente) {
            Cliente::create($paciente);
        }

        $this->command->info('✅ Se crearon ' . count($pacientes) . ' pacientes exitosamente.');
    }
}
