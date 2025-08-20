<?php

namespace App\Filament\User\Resources\Clientes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Split;
use Filament\Support\Colors\Color;
use Illuminate\Database\Eloquent\Builder;

class ClientesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->label('Nombre del Paciente')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->icon('heroicon-o-user'),

                TextColumn::make('dni')
                    ->label('DNI')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('DNI copiado')
                    ->tooltip('Click para copiar')
                    ->icon('heroicon-o-identification'),

                TextColumn::make('edad')
                    ->label('Edad')
                    ->getStateUsing(function ($record) {
                        return $record->fecha_nacimiento ?
                            $record->fecha_nacimiento->age . ' años' : 'N/A';
                    })
                    ->sortable()
                    ->alignCenter()
                    ->icon('heroicon-o-calendar-days'),

                TextColumn::make('telefono')
                    ->label('Teléfono')
                    ->searchable()
                    ->toggleable()
                    ->copyable()
                    ->icon('heroicon-o-phone'),

                TextColumn::make('historia_count')
                    ->label('Consultas')
                    ->counts('historia')
                    ->badge()
                    ->color('info')
                    ->alignCenter()
                    ->sortable()
                    ->icon('heroicon-o-document-text'),

                TextColumn::make('ultima_consulta')
                    ->label('Última Consulta')
                    ->getStateUsing(function ($record) {
                        $ultimaConsulta = $record->historia()
                            ->latest('fecha_consulta')
                            ->first();
                        return $ultimaConsulta ?
                            $ultimaConsulta->fecha_consulta->format('d/m/Y') : 'Nunca';
                    })
                    ->sortable()
                    ->color('gray')
                    ->icon('heroicon-o-clock'),

                BadgeColumn::make('activo')
                    ->label('Estado')
                    ->formatStateUsing(fn ($state) => $state ? 'Activo' : 'Inactivo')
                    ->colors([
                        'success' => 'Activo',
                        'danger' => 'Inactivo',
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 'Activo',
                        'heroicon-o-x-circle' => 'Inactivo',
                    ])
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('activo')
                    ->label('Estado del Paciente')
                    ->options([
                        1 => 'Activos',
                        0 => 'Inactivos'
                    ]),

                Filter::make('con_consultas')
                    ->label('Con consultas médicas')
                    ->query(fn (Builder $query): Builder =>
                    $query->whereHas('historia')
                    ),

                Filter::make('sin_consultas')
                    ->label('Sin consultas médicas')
                    ->query(fn (Builder $query): Builder =>
                    $query->whereDoesntHave('historia')
                    ),

                Filter::make('fecha_nacimiento')
                    ->form([
                        DatePicker::make('desde')
                            ->label('Nacido desde'),
                        DatePicker::make('hasta')
                            ->label('Nacido hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['desde'],
                                fn (Builder $query, $date): Builder =>
                                $query->whereDate('fecha_nacimiento', '>=', $date),
                            )
                            ->when(
                                $data['hasta'],
                                fn (Builder $query, $date): Builder =>
                                $query->whereDate('fecha_nacimiento', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Ver')
                    ->icon('heroicon-o-eye')
                    ->color('info'),

                EditAction::make()
                    ->label('Editar')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning'),

                // Acción para ver historia clínica usando Infolist
                Action::make('ver_historia')
                    ->label('Historia Clínica')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->infolist(fn ($record): Infolist =>
                    self::historiaClinicaInfolist($record)
                    )
                    ->modalWidth('7xl'),

                // Acción para nueva consulta
                Action::make('nueva_consulta')
                    ->label('Nueva Consulta')
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(fn ($record) => route('filament.user.resources.historia.create', [
                        'cliente_id' => $record->id
                    ]))
                    ->openUrlInNewTab(false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Eliminar seleccionados')
                        ->requiresConfirmation()
                        ->modalHeading('Eliminar pacientes')
                        ->modalDescription('¿Estás seguro de que quieres eliminar estos pacientes? Esta acción también eliminará su historia clínica.')
                        ->modalSubmitActionLabel('Sí, eliminar'),
                ]),
            ])
            ->emptyStateHeading('No hay pacientes registrados')
            ->emptyStateDescription('Comienza agregando tu primer paciente al sistema.')
            ->emptyStateIcon('heroicon-o-user-group')
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }

    public static function historiaClinicaInfolist($record): Infolist
    {
        return Infolist::make()
            ->record($record)
            ->schema([
                // Información del paciente
                Section::make('Información del Paciente')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Split::make([
                            Grid::make(3)
                                ->schema([
                                    TextEntry::make('nombre')
                                        ->label('Nombre Completo')
                                        ->icon('heroicon-o-user')
                                        ->copyable()
                                        ->weight('bold')
                                        ->size('lg'),

                                    TextEntry::make('dni')
                                        ->label('DNI')
                                        ->icon('heroicon-o-identification')
                                        ->copyable()
                                        ->badge()
                                        ->color('gray'),

                                    TextEntry::make('edad')
                                        ->label('Edad')
                                        ->getStateUsing(fn ($record) =>
                                        $record->fecha_nacimiento ?
                                            $record->fecha_nacimiento->age . ' años' : 'N/A'
                                        )
                                        ->icon('heroicon-o-calendar-days')
                                        ->badge()
                                        ->color('info'),

                                    TextEntry::make('email')
                                        ->label('Email')
                                        ->icon('heroicon-o-envelope')
                                        ->copyable()
                                        ->color('primary'),

                                    TextEntry::make('telefono')
                                        ->label('Teléfono')
                                        ->icon('heroicon-o-phone')
                                        ->copyable()
                                        ->placeholder('No registrado'),

                                    TextEntry::make('activo')
                                        ->label('Estado')
                                        ->formatStateUsing(fn ($state) => $state ? 'Activo' : 'Inactivo')
                                        ->badge()
                                        ->color(fn ($state) => $state ? 'success' : 'danger')
                                        ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle'),
                                ]),
                        ]),

                        TextEntry::make('direccion')
                            ->label('Dirección')
                            ->icon('heroicon-o-map-pin')
                            ->placeholder('No registrada')
                            ->columnSpanFull(),

                        TextEntry::make('contacto_emergencia')
                            ->label('Contacto de Emergencia')
                            ->icon('heroicon-o-exclamation-triangle')
                            ->placeholder('No registrado')
                            ->color('warning')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(false),

                // Estadísticas rápidas
                Section::make('Estadísticas de Consultas')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('total_consultas')
                                    ->label('Total Consultas')
                                    ->getStateUsing(fn ($record) => $record->historia()->count())
                                    ->badge()
                                    ->size('xl')
                                    ->color('primary')
                                    ->icon('heroicon-o-document-text'),

                                TextEntry::make('consultas_activas')
                                    ->label('Consultas Activas')
                                    ->getStateUsing(fn ($record) =>
                                    $record->historia()->where('estado', 'activa')->count()
                                    )
                                    ->badge()
                                    ->size('xl')
                                    ->color('success')
                                    ->icon('heroicon-o-check-circle'),

                                TextEntry::make('controles')
                                    ->label('Controles')
                                    ->getStateUsing(fn ($record) =>
                                    $record->historia()->where('tipo_consulta', 'control')->count()
                                    )
                                    ->badge()
                                    ->size('xl')
                                    ->color('info')
                                    ->icon('heroicon-o-arrow-path'),

                                TextEntry::make('emergencias')
                                    ->label('Emergencias')
                                    ->getStateUsing(fn ($record) =>
                                    $record->historia()->where('tipo_consulta', 'emergencia')->count()
                                    )
                                    ->badge()
                                    ->size('xl')
                                    ->color('danger')
                                    ->icon('heroicon-o-exclamation-triangle'),
                            ])
                    ])
                    ->collapsible()
                    ->collapsed(true),

                // Historia clínica
                Section::make('Historia Clínica')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->headerActions([
                        \Filament\Infolists\Components\Actions\Action::make('nueva_consulta')
                            ->label('Nueva Consulta')
                            ->icon('heroicon-o-plus')
                            ->color('primary')
                            ->url(fn ($record) => route('filament.user.resources.historia.create', [
                                'cliente_id' => $record->id
                            ])),
                    ])
                    ->schema([
                        RepeatableEntry::make('historia')
                            ->schema([
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('fecha_consulta')
                                            ->label('Fecha')
                                            ->date('d/m/Y')
                                            ->icon('heroicon-o-calendar')
                                            ->color('gray')
                                            ->weight('medium'),

                                        TextEntry::make('tipo_consulta')
                                            ->label('Tipo')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'consulta' => 'primary',
                                                'control' => 'info',
                                                'emergencia' => 'danger',
                                                'cirugia' => 'warning',
                                                default => 'gray',
                                            })
                                            ->icon(fn (string $state): string => match ($state) {
                                                'consulta' => 'heroicon-o-chat-bubble-left-right',
                                                'control' => 'heroicon-o-arrow-path',
                                                'emergencia' => 'heroicon-o-exclamation-triangle',
                                                'cirugia' => 'heroicon-o-scissors',
                                                default => 'heroicon-o-document',
                                            }),

                                        TextEntry::make('medico_tratante')
                                            ->label('Médico')
                                            ->icon('heroicon-o-user-circle')
                                            ->color('success'),

                                        TextEntry::make('estado')
                                            ->label('Estado')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'activa' => 'success',
                                                'archivada' => 'warning',
                                                'eliminada' => 'danger',
                                                default => 'gray',
                                            })
                                            ->icon(fn (string $state): string => match ($state) {
                                                'activa' => 'heroicon-o-check-circle',
                                                'archivada' => 'heroicon-o-archive-box',
                                                'eliminada' => 'heroicon-o-trash',
                                                default => 'heroicon-o-question-mark-circle',
                                            }),
                                    ]),

                                TextEntry::make('motivo_consulta')
                                    ->label('Motivo de Consulta')
                                    ->icon('heroicon-o-chat-bubble-left')
                                    ->weight('medium')
                                    ->color('primary')
                                    ->columnSpanFull(),

                                Grid::make(2)
                                    ->schema([
                                        TextEntry::make('sintomas')
                                            ->label('Síntomas')
                                            ->icon('heroicon-o-heart')
                                            ->prose()
                                            ->placeholder('No especificados')
                                            ->color('orange'),

                                        TextEntry::make('diagnostico')
                                            ->label('Diagnóstico')
                                            ->icon('heroicon-o-magnifying-glass')
                                            ->prose()
                                            ->weight('medium')
                                            ->color('blue'),
                                    ]),

                                TextEntry::make('tratamiento')
                                    ->label('Tratamiento')
                                    ->icon('heroicon-o-beaker')
                                    ->prose()
                                    ->color('green')
                                    ->columnSpanFull(),

                                TextEntry::make('observaciones')
                                    ->label('Observaciones')
                                    ->icon('heroicon-o-pencil-square')
                                    ->prose()
                                    ->placeholder('Sin observaciones adicionales')
                                    ->color('gray')
                                    ->columnSpanFull(),
                            ])
                            ->columns(1)
                            ->emptyStateHeading('Sin historia clínica')
                            ->emptyStateDescription('Este paciente no tiene consultas registradas en su historia clínica.')
                            ->emptyStateIcon('heroicon-o-document-plus')
                            ->itemLabel(fn (array $state): ?string =>
                                ($state['fecha_consulta'] ?? '') . ' - ' . ($state['motivo_consulta'] ?? 'Sin motivo')
                            )
                            ->defaultItems(0)
                            ->addActionLabel('Ver más consultas')
                            ->reorderableWithButtons()
                            ->collapsible(),
                    ])
                    ->collapsible()
                    ->collapsed(false),
            ]);
    }
}
