<?php

namespace App\Filament\User\Resources\Clientes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use \Filament\Tables\Columns\Layout\Split;
use \Filament\Actions\Action;
use Filament\Infolists\Components;

class ClienteInfolist
{
    public static function configure(): array
    {
        return [
                Section::make()
                    ->schema([
                        Split::make([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('nombre')
                                        ->label('Nombre Completo')
                                        ->size('xl')
                                        ->weight('bold')
                                        ->icon('heroicon-o-user')
                                        ->copyable()
                                        ->copyMessage('Nombre copiado')
                                        ->color('primary'),

                                    TextEntry::make('dni')
                                        ->label('DNI')
                                        ->size('lg')
                                        ->icon('heroicon-o-identification')
                                        ->copyable()
                                        ->copyMessage('DNI copiado')
                                        ->badge()
                                        ->color('gray'),

                                    TextEntry::make('edad')
                                        ->label('Edad')
                                        ->state(fn ($record) =>
                                        $record->fecha_nacimiento ?
                                            $record->fecha_nacimiento->age . ' años' : 'N/A'
                                        )
                                        ->icon('heroicon-o-calendar-days')
                                        ->badge()
                                        ->color('info'),

                                    TextEntry::make('activo')
                                        ->label('Estado del Paciente')
                                        ->formatStateUsing(fn ($state) => $state ? 'Activo' : 'Inactivo')
                                        ->badge()
                                        ->color(fn ($state) => $state ? 'success' : 'danger')
                                        ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                                        ->size('lg'),
                                ]),
                        ]),
                    ])
                    ->columnSpan('full'),

                // Información Personal
                Section::make('Información Personal')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('fecha_nacimiento')
                                    ->label('Fecha de Nacimiento')
                                    ->date('d/m/Y')
                                    ->icon('heroicon-o-cake')
                                    ->color('primary'),

                                TextEntry::make('email')
                                    ->label('Correo Electrónico')
                                    ->icon('heroicon-o-envelope')
                                    ->copyable()
                                    ->copyMessage('Email copiado')
                                    ->color('blue'),

                                TextEntry::make('telefono')
                                    ->label('Teléfono')
                                    ->icon('heroicon-o-phone')
                                    ->copyable()
                                    ->copyMessage('Teléfono copiado')
                                    ->placeholder('No registrado')
                                    ->color('green'),
                            ]),

                        TextEntry::make('direccion')
                            ->label('Dirección')
                            ->icon('heroicon-o-map-pin')
                            ->placeholder('No registrada')
                            ->markdown()
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(false),

                // Contacto de Emergencia
                Section::make('Contacto de Emergencia')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->schema([
                        TextEntry::make('contacto_emergencia')
                            ->label('Información de Contacto')
                            ->placeholder('No registrado')
                            ->markdown()
                            ->color('warning')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(true),

                // Estadísticas de Historia Clínica
                Section::make('Resumen de Historia Clínica')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('total_consultas')
                                    ->label('Total de Consultas')
                                    ->state(fn ($record) => $record->historia()->count())
                                    ->badge()
                                    ->size('xl')
                                    ->color('primary')
                                    ->icon('heroicon-o-document-text'),

                                TextEntry::make('consultas_activas')
                                    ->label('Consultas Activas')
                                    ->state(fn ($record) =>
                                    $record->historia()->where('estado', 'activa')->count()
                                    )
                                    ->badge()
                                    ->size('xl')
                                    ->color('success')
                                    ->icon('heroicon-o-check-circle'),

                                TextEntry::make('ultima_consulta')
                                    ->label('Última Consulta')
                                    ->state(function ($record) {
                                        $ultima = $record->historia()
                                            ->latest('fecha_consulta')
                                            ->first();
                                        return $ultima ?
                                            $ultima->fecha_consulta->format('d/m/Y') : 'Nunca';
                                    })
                                    ->badge()
                                    ->size('lg')
                                    ->color('info')
                                    ->icon('heroicon-o-clock'),

                                TextEntry::make('medicos_tratantes')
                                    ->label('Médicos Tratantes')
                                    ->state(function ($record) {
                                        $medicos = $record->historia()
                                            ->distinct('medico_tratante')
                                            ->pluck('medico_tratante')
                                            ->filter()
                                            ->count();
                                        return $medicos ?: 'Ninguno';
                                    })
                                    ->badge()
                                    ->size('lg')
                                    ->color('purple')
                                    ->icon('heroicon-o-user-group'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(false),

                // Últimas Consultas
                Section::make('Últimas 3 Consultas')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->headerActions([
                        Action::make('ver_historia_completa')
                            ->label('Ver Historia Completa')
                            ->icon('heroicon-o-document-text')
                            ->color('primary')
                            ->url(fn ($record) => route('filament.user.resources.clientes.historia', $record)),

                        Action::make('nueva_consulta')
                            ->label('Nueva Consulta')
                            ->icon('heroicon-o-plus')
                            ->color('success')
                            ->url(fn ($record) => route('filament.user.resources.historia.create', [
                                'cliente_id' => $record->id
                            ])),
                    ])
                    ->schema([
                        TextEntry::make('ultimas_consultas')
                            ->label('')
                            ->state(function ($record) {
                                $consultas = $record->historia()
                                    ->latest('fecha_consulta')
                                    ->limit(3)
                                    ->get();

                                if ($consultas->isEmpty()) {
                                    return 'Este paciente no tiene consultas registradas.';
                                }

                                return $consultas->map(function ($consulta) {
                                    return sprintf(
                                        "📅 %s | %s | %s\n🏥 %s\n💊 %s\n",
                                        $consulta->fecha_consulta->format('d/m/Y'),
                                        ucfirst($consulta->tipo_consulta),
                                        $consulta->medico_tratante,
                                        $consulta->motivo_consulta,
                                        $consulta->diagnostico
                                    );
                                })->join("\n" . str_repeat('─', 60) . "\n");
                            })
                            ->markdown()
                            ->color('gray')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(true),

                // Información del Sistema
                Section::make('Información del Sistema')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Registrado el')
                                    ->dateTime('d/m/Y H:i')
                                    ->icon('heroicon-o-plus-circle')
                                    ->color('success'),

                                TextEntry::make('updated_at')
                                    ->label('Última actualización')
                                    ->dateTime('d/m/Y H:i')
                                    ->icon('heroicon-o-pencil-square')
                                    ->color('warning'),

                                TextEntry::make('id')
                                    ->label('ID del Sistema')
                                    ->badge()
                                    ->color('gray')
                                    ->icon('heroicon-o-hashtag'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(true),

                // Acciones Rápidas
                Section::make('Acciones Rápidas')
                    ->icon('heroicon-o-bolt')
                    ->schema([
                        Actions::make([
                            Action::make('editar')
                                ->label('Editar Paciente')
                                ->icon('heroicon-o-pencil-square')
                                ->color('warning')
                                ->url(fn ($record) => route('filament.user.resources.clientes.edit', $record)),

                            Action::make('nueva_consulta')
                                ->label('Registrar Consulta')
                                ->icon('heroicon-o-plus')
                                ->color('success')
                                ->url(fn ($record) => route('filament.user.resources.historia.create', [
                                    'cliente_id' => $record->id
                                ])),

                            Action::make('imprimir')
                                ->label('Imprimir Ficha')
                                ->icon('heroicon-o-printer')
                                ->color('gray')
                                ->action(function ($record) {
                                    // Lógica para generar PDF o imprimir
                                    return redirect()->route('paciente.ficha.pdf', $record);
                                }),

                            Action::make('exportar')
                                ->label('Exportar Historia')
                                ->icon('heroicon-o-arrow-down-tray')
                                ->color('info')
                                ->action(function ($record) {
                                    // Lógica para exportar historia clínica
                                    return redirect()->route('paciente.historia.export', $record);
                                }),
                        ])
                            ->alignment('center')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(true),
            ];
    }
}
