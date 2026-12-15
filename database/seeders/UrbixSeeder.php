<?php

namespace Database\Seeders;

use App\Models\Documento;
use App\Models\Expediente;
use App\Models\Fotografia;
use App\Models\Inmueble;
use App\Models\MensajeChat;
use App\Models\Permiso;
use App\Models\Plantilla;
use App\Models\Rol;
use App\Models\Solicitud;
use App\Models\Usuario;
use App\Models\Visita;
use Illuminate\Database\Seeder;

class UrbixSeeder extends Seeder
{
    /**
     * Seed roles (Cliente, Administrador), permissions, templates, users, properties, chat, and operational records.
     */
    public function run(): void
    {
        $rolCliente = Rol::firstOrCreate(
            ['nombre' => 'Cliente'],
            ['descripcion' => 'Usuario comprador o arrendatario', 'estado' => true]
        );

        $rolAdmin = Rol::firstOrCreate(
            ['nombre' => 'Administrador'],
            ['descripcion' => 'Gestor operativo y administrador Urbix', 'estado' => true]
        );

        // Si existía el rol Empresa de una versión anterior, migrar sus usuarios a Cliente y eliminar el rol Empresa
        $rolEmpresaAntiguo = Rol::where('nombre', 'Empresa')->first();
        if ($rolEmpresaAntiguo) {
            $usuariosEmpresa = $rolEmpresaAntiguo->usuarios()->get();
            foreach ($usuariosEmpresa as $usuarioAntiguo) {
                $usuarioAntiguo->roles()->sync([$rolCliente->id_rol => ['fecha_asignacion' => now()]]);
            }
            $rolEmpresaAntiguo->permisos()->detach();
            $rolEmpresaAntiguo->delete();
        }

        $permisos = [
            ['nombre' => 'inmuebles.gestionar', 'descripcion' => 'Crear, editar, publicar y eliminar inmuebles', 'id_modulo' => 1],
            ['nombre' => 'visitas.gestionar', 'descripcion' => 'Gestionar agenda y estados de visitas', 'id_modulo' => 2],
            ['nombre' => 'expedientes.gestionar', 'descripcion' => 'Administrar expedientes de compra y arriendo', 'id_modulo' => 3],
            ['nombre' => 'documentos.generar', 'descripcion' => 'Generar documentos y contratos desde plantillas', 'id_modulo' => 4],
            ['nombre' => 'solicitudes.gestionar', 'descripcion' => 'Atender y responder solicitudes de contacto', 'id_modulo' => 5],
            ['nombre' => 'usuarios.gestionar', 'descripcion' => 'Administrar usuarios y roles', 'id_modulo' => 6],
        ];

        $permisoModels = collect($permisos)->map(
            fn (array $item): Permiso => Permiso::firstOrCreate(
                ['nombre' => $item['nombre']],
                ['descripcion' => $item['descripcion'], 'id_modulo' => $item['id_modulo']]
            )
        );

        $rolAdmin->permisos()->syncWithoutDetaching($permisoModels->pluck('id_permiso')->all());

        // 1. Administradores
        $admin = Usuario::updateOrCreate(
            ['correo' => 'admin@urbix.com'],
            [
                'nombre' => 'Administrador',
                'apellido' => 'Urbix',
                'razon_social' => null,
                'contrasena' => 'Urbix2026*',
                'telefono' => '3175329929',
                'fecha_registro' => now(),
                'estado' => true,
                'n_documento' => '1000000001',
                'tipo_documento' => 'CC',
            ]
        );
        $admin->roles()->sync([$rolAdmin->id_rol => ['fecha_asignacion' => now()]]);

        // 2. Clientes (activos + 1 inactivo para probar control de acceso)
        $clienteSofia = Usuario::updateOrCreate(
            ['correo' => 'sofia.valdivia@urbix.com'],
            [
                'nombre' => 'Sofía',
                'apellido' => 'Valdivia',
                'razon_social' => null,
                'contrasena' => 'Urbix2026*',
                'telefono' => '3105551234',
                'fecha_registro' => now(),
                'estado' => true,
                'n_documento' => '1020304050',
                'tipo_documento' => 'CC',
            ]
        );
        $clienteSofia->roles()->sync([$rolCliente->id_rol => ['fecha_asignacion' => now()]]);

        $clienteCarlos = Usuario::updateOrCreate(
            ['correo' => 'carlos.mendoza@urbix.com'],
            [
                'nombre' => 'Carlos',
                'apellido' => 'Mendoza',
                'razon_social' => null,
                'contrasena' => 'Urbix2026*',
                'telefono' => '3209876543',
                'fecha_registro' => now(),
                'estado' => true,
                'n_documento' => '1030405060',
                'tipo_documento' => 'CC',
            ]
        );
        $clienteCarlos->roles()->sync([$rolCliente->id_rol => ['fecha_asignacion' => now()]]);

        $clienteCamila = Usuario::updateOrCreate(
            ['correo' => 'camila.torres@urbix.com'],
            [
                'nombre' => 'Camila',
                'apellido' => 'Torres',
                'razon_social' => null,
                'contrasena' => 'Urbix2026*',
                'telefono' => '3146667788',
                'fecha_registro' => now(),
                'estado' => true,
                'n_documento' => '1045789123',
                'tipo_documento' => 'CC',
            ]
        );
        $clienteCamila->roles()->sync([$rolCliente->id_rol => ['fecha_asignacion' => now()]]);

        $clienteInactivo = Usuario::updateOrCreate(
            ['correo' => 'inactivo@urbix.com'],
            [
                'nombre' => 'Diego',
                'apellido' => 'Navarro',
                'razon_social' => null,
                'contrasena' => 'Urbix2026*',
                'telefono' => '3012223344',
                'fecha_registro' => now()->subMonths(2),
                'estado' => false,
                'n_documento' => '1050998877',
                'tipo_documento' => 'CE',
            ]
        );
        $clienteInactivo->roles()->sync([$rolCliente->id_rol => ['fecha_asignacion' => now()->subMonths(2)]]);

        // 3. Plantillas legales
        $plantillaPromesa = Plantilla::firstOrCreate(
            ['nombre' => 'Promesa de Compraventa Residencial'],
            [
                'tipo_documento' => 'Promesa de Compraventa',
                'archivo' => 'plantillas/promesa-compraventa-urbix.blade.php',
                'es_predeterminada' => true,
                'id_administrador' => $admin->id_usuario,
            ]
        );

        $plantillaArriendo = Plantilla::firstOrCreate(
            ['nombre' => 'Contrato de Arrendamiento Urbano'],
            [
                'tipo_documento' => 'Contrato de Arrendamiento',
                'archivo' => 'plantillas/contrato-arrendamiento-urbix.blade.php',
                'es_predeterminada' => false,
                'id_administrador' => $admin->id_usuario,
            ]
        );

        $plantillaActa = Plantilla::firstOrCreate(
            ['nombre' => 'Acta de Visita e Inspección Inmobiliaria'],
            [
                'tipo_documento' => 'Acta de Visita',
                'archivo' => 'plantillas/acta-visita-urbix.blade.php',
                'es_predeterminada' => false,
                'id_administrador' => $admin->id_usuario,
            ]
        );

        $plantillaOtrosi = Plantilla::firstOrCreate(
            ['nombre' => 'Otrosí Modificatorio de Contrato'],
            [
                'tipo_documento' => 'Otrosí',
                'archivo' => 'plantillas/otrosi-modificatorio-urbix.blade.php',
                'es_predeterminada' => false,
                'id_administrador' => $admin->id_usuario,
            ]
        );

        // 4. Inmuebles + Galería (todos los estados: Disponible, Borrador, Reservado, Vendido)
        $propertiesData = [
            [
                'titulo' => 'Residencia Altos del Chicó',
                'descripcion' => 'Residencia contemporánea con ventanales piso-techo, terraza privada y acabados en madera natural.',
                'tipo_inmueble' => 'Casa',
                'precio' => 1450000000.00,
                'direccion' => 'Calle 94 # 11A - 45',
                'ciudad' => 'Bogotá',
                'area_m2' => 340,
                'habitaciones' => 4,
                'banos' => 5,
                'garajes' => 3,
                'estado' => 'Disponible',
                'destacado' => true,
                'vistas_count' => 8,
                'fotos' => [
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Penthouse Provenza Sky',
                'descripcion' => 'Penthouse dúplex con vista panorámica al valle, jacuzzi en terraza y ascensor privado.',
                'tipo_inmueble' => 'Apartamento',
                'precio' => 980000000.00,
                'direccion' => 'Carrera 35 # 7 - 80',
                'ciudad' => 'Medellín',
                'area_m2' => 220,
                'habitaciones' => 3,
                'banos' => 4,
                'garajes' => 2,
                'estado' => 'Disponible',
                'destacado' => true,
                'vistas_count' => 5,
                'fotos' => [
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Villa Campestre Ciudad Jardín',
                'descripcion' => 'Amplia casa rodeada de zonas verdes, piscina privada y pérgola social.',
                'tipo_inmueble' => 'Casa',
                'precio' => 1120000000.00,
                'direccion' => 'Calle 15 # 105 - 22',
                'ciudad' => 'Cali',
                'area_m2' => 410,
                'habitaciones' => 5,
                'banos' => 5,
                'garajes' => 4,
                'estado' => 'Disponible',
                'fotos' => [
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Apartamento Parque 93 Suite',
                'descripcion' => 'Apartamento ejecutivo a pasos del Parque de la 93, cocina abierta e iluminación domótica.',
                'tipo_inmueble' => 'Apartamento',
                'precio' => 690000000.00,
                'direccion' => 'Carrera 13 # 93B - 18',
                'ciudad' => 'Bogotá',
                'area_m2' => 135,
                'habitaciones' => 2,
                'banos' => 3,
                'garajes' => 2,
                'estado' => 'Disponible',
                'destacado' => true,
                'vistas_count' => 5,
                'fotos' => [
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Casa Colonial La Castellana',
                'descripcion' => 'Arquitectura tradicional renovada con patio interior, estudio independiente y 4 habitaciones.',
                'tipo_inmueble' => 'Casa',
                'precio' => 840000000.00,
                'direccion' => 'Transversal 42 # 85 - 12',
                'ciudad' => 'Bogotá',
                'area_m2' => 290,
                'habitaciones' => 4,
                'banos' => 4,
                'garajes' => 2,
                'estado' => 'Reservado',
                'fotos' => [
                    'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Loft Industrial El Poblado',
                'descripcion' => 'Loft de doble altura con diseño minimalista, balcón amplio y gimnasio en edificio.',
                'tipo_inmueble' => 'Apartamento',
                'precio' => 540000000.00,
                'direccion' => 'Calle 10A # 38 - 50',
                'ciudad' => 'Medellín',
                'area_m2' => 98,
                'habitaciones' => 1,
                'banos' => 2,
                'garajes' => 1,
                'estado' => 'Disponible',
                'fotos' => [
                    'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Residencia Bocagrande Frente al Mar',
                'descripcion' => 'Apartamento panorámico con balcón frente al Caribe, acabados en mármol y club privado.',
                'tipo_inmueble' => 'Apartamento',
                'precio' => 1280000000.00,
                'direccion' => 'Av. San Martín # 8 - 110',
                'ciudad' => 'Cartagena',
                'area_m2' => 210,
                'habitaciones' => 3,
                'banos' => 4,
                'garajes' => 2,
                'estado' => 'Disponible',
                'destacado' => true,
                'vistas_count' => 5,
                'fotos' => [
                    'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Proyecto Villa Santos En Borrador',
                'descripcion' => 'Casa en etapa de alistamiento documental previa a publicación oficial en Urbix.',
                'tipo_inmueble' => 'Casa',
                'precio' => 760000000.00,
                'direccion' => 'Carrera 51B # 106 - 30',
                'ciudad' => 'Barranquilla',
                'area_m2' => 250,
                'habitaciones' => 4,
                'banos' => 3,
                'garajes' => 2,
                'estado' => 'Borrador',
                'fotos' => [
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Penthouse Rosales Panorama',
                'descripcion' => 'Penthouse entregado con terraza verde, chimenea a gas y vista 270 grados a los cerros.',
                'tipo_inmueble' => 'Apartamento',
                'precio' => 1620000000.00,
                'direccion' => 'Calle 74 # 2 - 40',
                'ciudad' => 'Bogotá',
                'area_m2' => 275,
                'habitaciones' => 3,
                'banos' => 4,
                'garajes' => 3,
                'estado' => 'Vendido',
                'fotos' => [
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Casa Boutique El Peñón',
                'descripcion' => 'Casa remodelada en borrador comercial lista para revisión de inventario.',
                'tipo_inmueble' => 'Casa',
                'precio' => 790000000.00,
                'direccion' => 'Carrera 4 Oeste # 3 - 25',
                'ciudad' => 'Cali',
                'area_m2' => 230,
                'habitaciones' => 3,
                'banos' => 3,
                'garajes' => 2,
                'estado' => 'Borrador',
                'fotos' => [
                    'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Apartamento Cabecera Park',
                'descripcion' => 'Apartamento luminoso cerca al parque San Pío con balcón, estudio y zona coworking.',
                'tipo_inmueble' => 'Apartamento',
                'precio' => 485000000.00,
                'direccion' => 'Carrera 36 # 48 - 20',
                'ciudad' => 'Bucaramanga',
                'area_m2' => 112,
                'habitaciones' => 3,
                'banos' => 2,
                'garajes' => 1,
                'estado' => 'Disponible',
                'fotos' => [
                    'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
            [
                'titulo' => 'Villa Marina Santa Marta',
                'descripcion' => 'Residencia vacacional frente a la marina internacional con acabados costeros de lujo.',
                'tipo_inmueble' => 'Casa',
                'precio' => 1350000000.00,
                'direccion' => 'Calle 22 # 1 - 65',
                'ciudad' => 'Santa Marta',
                'area_m2' => 310,
                'habitaciones' => 4,
                'banos' => 4,
                'garajes' => 2,
                'estado' => 'Vendido',
                'fotos' => [
                    'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1000&q=80',
                ],
            ],
        ];

        $createdProperties = [];
        foreach ($propertiesData as $item) {
            $inmueble = Inmueble::updateOrCreate(
                ['titulo' => $item['titulo']],
                [
                    'descripcion' => $item['descripcion'],
                    'tipo_inmueble' => $item['tipo_inmueble'],
                    'precio' => $item['precio'],
                    'direccion' => $item['direccion'],
                    'ciudad' => $item['ciudad'],
                    'area_m2' => $item['area_m2'],
                    'habitaciones' => $item['habitaciones'],
                    'banos' => $item['banos'],
                    'garajes' => $item['garajes'],
                    'estado' => $item['estado'],
                    'destacado' => $item['destacado'] ?? false,
                    'vistas_count' => $item['vistas_count'] ?? 0,
                ]
            );

            foreach ($item['fotos'] as $idx => $url) {
                Fotografia::firstOrCreate(
                    ['id_inmueble' => $inmueble->id_inmueble, 'orden' => $idx + 1],
                    [
                        'url' => $url,
                        'descripcion' => $idx === 0 ? 'Portada' : 'Galería '.($idx + 1),
                        'fecha_publicacion' => now(),
                    ]
                );
            }

            $createdProperties[$item['titulo']] = $inmueble;
        }

        // 5. Expedientes, Visitas y Documentos Legales
        $propChico = $createdProperties['Residencia Altos del Chicó'];
        $propProvenza = $createdProperties['Penthouse Provenza Sky'];
        $propCiudadJardin = $createdProperties['Villa Campestre Ciudad Jardín'];
        $propParque93 = $createdProperties['Apartamento Parque 93 Suite'];
        $propCastellana = $createdProperties['Casa Colonial La Castellana'];
        $propPoblado = $createdProperties['Loft Industrial El Poblado'];
        $propBocagrande = $createdProperties['Residencia Bocagrande Frente al Mar'];
        $propRosales = $createdProperties['Penthouse Rosales Panorama'];
        $propCabecera = $createdProperties['Apartamento Cabecera Park'];

        $ensureExpediente = function (
            Usuario $cliente,
            Inmueble $inmueble,
            string $tipoProceso,
            string $estado,
            string $fechaInicio,
            ?string $fechaFin = null
        ): Expediente {
            $existing = Expediente::query()
                ->where('id_inmueble', $inmueble->id_inmueble)
                ->where('tipo_proceso', $tipoProceso)
                ->where('estado', $estado)
                ->whereHas('usuarios', fn ($q) => $q->where('usuario.id_usuario', $cliente->id_usuario))
                ->first();

            if ($existing) {
                return $existing;
            }

            $expediente = Expediente::create([
                'id_inmueble' => $inmueble->id_inmueble,
                'tipo_proceso' => $tipoProceso,
                'estado' => $estado,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'rol_expediente' => 'Cliente',
            ]);

            $cliente->expedientes()->syncWithoutDetaching([$expediente->id_proceso]);

            return $expediente;
        };

        $expCompraSofia = $ensureExpediente($clienteSofia, $propChico, 'Compra', 'En Estudio', now()->subDays(5)->toDateString());
        $expArriendoSofia = $ensureExpediente($clienteSofia, $propParque93, 'Arriendo', 'Aprobado', now()->subDays(10)->toDateString());
        $expVisitaSofia1 = $ensureExpediente($clienteSofia, $propProvenza, 'Visita Comercial', 'Activo', now()->toDateString());
        $expVisitaSofia2 = $ensureExpediente($clienteSofia, $propChico, 'Visita Comercial', 'Activo', now()->toDateString());
        $expCerradoSofia = $ensureExpediente($clienteSofia, $propRosales, 'Compra', 'Cerrado', now()->subDays(45)->toDateString(), now()->subDays(10)->toDateString());
        $expRechazadoSofia = $ensureExpediente($clienteSofia, $propPoblado, 'Arriendo', 'Rechazado', now()->subDays(20)->toDateString(), now()->subDays(14)->toDateString());

        $expCompraCarlos = $ensureExpediente($clienteCarlos, $propBocagrande, 'Compra', 'En Escrituración', now()->subDays(12)->toDateString());
        $expArriendoCarlos = $ensureExpediente($clienteCarlos, $propCabecera, 'Arriendo', 'En Estudio', now()->subDays(3)->toDateString());
        $ensureExpediente($clienteCarlos, $propCiudadJardin, 'Compra', 'Aprobado', now()->subDays(8)->toDateString());
        $expVisitaCarlos2 = $ensureExpediente($clienteCarlos, $propCabecera, 'Visita Comercial', 'Activo', now()->toDateString());

        $ensureExpediente($clienteCamila, $propCastellana, 'Compra', 'En Estudio', now()->subDays(6)->toDateString());
        $expVisitaCamila1 = $ensureExpediente($clienteCamila, $propCabecera, 'Visita Comercial', 'Activo', now()->subDays(4)->toDateString());
        $expVisitaCamila2 = $ensureExpediente($clienteCamila, $propCiudadJardin, 'Visita Comercial', 'Activo', now()->toDateString());

        $visitasData = [
            [
                'cliente' => $clienteSofia,
                'inmueble' => $propProvenza,
                'expediente' => $expVisitaSofia1,
                'fecha_visita' => now()->addDays(2)->setTime(11, 0),
                'estado' => 'Confirmada',
                'observaciones' => 'Interés en revisar terraza y zona de parqueaderos.',
            ],
            [
                'cliente' => $clienteSofia,
                'inmueble' => $propChico,
                'expediente' => $expVisitaSofia2,
                'fecha_visita' => now()->addDays(4)->setTime(15, 0),
                'estado' => 'Pendiente',
                'observaciones' => 'Visita con arquitecto asesor.',
            ],
            [
                'cliente' => $clienteSofia,
                'inmueble' => $propRosales,
                'expediente' => $expCerradoSofia,
                'fecha_visita' => now()->subDays(15)->setTime(10, 0),
                'estado' => 'Realizada',
                'observaciones' => 'Inspección final previa a entrega y escrituración.',
            ],
            [
                'cliente' => $clienteSofia,
                'inmueble' => $propPoblado,
                'expediente' => $expRechazadoSofia,
                'fecha_visita' => now()->subDays(3)->setTime(14, 0),
                'estado' => 'Cancelada',
                'observaciones' => 'Cliente reprogramó su interés hacia otro sector de Medellín.',
            ],
            [
                'cliente' => $clienteCarlos,
                'inmueble' => $propBocagrande,
                'expediente' => $expCompraCarlos,
                'fecha_visita' => now()->addDays(3)->setTime(10, 0),
                'estado' => 'Pendiente',
                'observaciones' => 'Recorrido por apartamento frente al mar.',
            ],
            [
                'cliente' => $clienteCarlos,
                'inmueble' => $propCabecera,
                'expediente' => $expVisitaCarlos2,
                'fecha_visita' => now()->addDays(5)->setTime(9, 0),
                'estado' => 'Confirmada',
                'observaciones' => 'Revisión de áreas sociales y parqueadero cubierto.',
            ],
            [
                'cliente' => $clienteCamila,
                'inmueble' => $propCabecera,
                'expediente' => $expVisitaCamila1,
                'fecha_visita' => now()->subDays(4)->setTime(16, 0),
                'estado' => 'Realizada',
                'observaciones' => 'Recorrido completo realizado.',
            ],
            [
                'cliente' => $clienteCamila,
                'inmueble' => $propCiudadJardin,
                'expediente' => $expVisitaCamila2,
                'fecha_visita' => now()->addDays(6)->setTime(11, 0),
                'estado' => 'Pendiente',
                'observaciones' => 'Visita familiar para evaluar jardín y piscina.',
            ],
        ];

        foreach ($visitasData as $visitaItem) {
            Visita::firstOrCreate(
                [
                    'id_inmueble' => $visitaItem['inmueble']->id_inmueble,
                    'id_usuario' => $visitaItem['cliente']->id_usuario,
                    'estado' => $visitaItem['estado'],
                ],
                [
                    'fecha_visita' => $visitaItem['fecha_visita'],
                    'observaciones' => $visitaItem['observaciones'],
                    'id_proceso' => $visitaItem['expediente']->id_proceso,
                ]
            );
        }

        $documentosData = [
            [
                'titulo' => 'Promesa de Compraventa - Altos del Chicó',
                'tipo_documento' => 'Promesa de Compraventa',
                'contenido' => "URBIX REAL ESTATE — Promesa de Compraventa\n\nExpediente N° #{$expCompraSofia->id_proceso}\nPromitente Comprador: Sofía Valdivia (CC 1020304050)\nPromitente Vendedor: Urbix Real Estate S.A.S.\nInmueble: Residencia Altos del Chicó - Calle 94 # 11A - 45, Bogotá\nValor pactado: $1.450.000.000 COP.",
                'estado' => 'Emitido',
                'expediente' => $expCompraSofia,
                'plantilla' => $plantillaPromesa,
            ],
            [
                'titulo' => 'Borrador Contrato Arrendamiento - Parque 93',
                'tipo_documento' => 'Contrato de Arrendamiento',
                'contenido' => "URBIX REAL ESTATE — Contrato de Arrendamiento Urbano\n\nExpediente N° #{$expArriendoSofia->id_proceso}\nArrendatario: Sofía Valdivia (CC 1020304050)\nArrendador: Urbix Real Estate S.A.S.\nInmueble: Apartamento Parque 93 Suite, Bogotá.",
                'estado' => 'Emitido',
                'expediente' => $expArriendoSofia,
                'plantilla' => $plantillaArriendo,
            ],
            [
                'titulo' => 'Acta de Visita - Penthouse Provenza Sky',
                'tipo_documento' => 'Acta de Visita',
                'contenido' => "URBIX REAL ESTATE — Acta de Visita e Inspección Inmobiliaria\n\nExpediente N° #{$expVisitaSofia1->id_proceso}\nVisitante: Sofía Valdivia (CC 1020304050)\nInmueble: Penthouse Provenza Sky - Carrera 35 # 7 - 80, Medellín.",
                'estado' => 'Emitido',
                'expediente' => $expVisitaSofia1,
                'plantilla' => $plantillaActa,
            ],
            [
                'titulo' => 'Otrosí Cierre Escrituración - Rosales',
                'tipo_documento' => 'Otrosí',
                'contenido' => "URBIX REAL ESTATE — Otrosí Modificatorio de Contrato\n\nExpediente N° #{$expCerradoSofia->id_proceso}\nComprador: Sofía Valdivia (CC 1020304050)\nInmueble: Penthouse Rosales Panorama, Bogotá.\nCláusula: Entrega material certificada a satisfacción.",
                'estado' => 'Emitido',
                'expediente' => $expCerradoSofia,
                'plantilla' => $plantillaOtrosi,
            ],
            [
                'titulo' => 'Promesa de Compraventa - Bocagrande',
                'tipo_documento' => 'Promesa de Compraventa',
                'contenido' => "URBIX REAL ESTATE — Promesa de Compraventa\n\nExpediente N° #{$expCompraCarlos->id_proceso}\nPromitente Comprador: Carlos Mendoza (CC 1030405060)\nInmueble: Residencia Bocagrande Frente al Mar - Av. San Martín # 8 - 110, Cartagena\nValor pactado: $1.280.000.000 COP.",
                'estado' => 'Emitido',
                'expediente' => $expCompraCarlos,
                'plantilla' => $plantillaPromesa,
            ],
            [
                'titulo' => 'Borrador Contrato Arrendamiento - Cabecera Park',
                'tipo_documento' => 'Contrato de Arrendamiento',
                'contenido' => "URBIX REAL ESTATE — Contrato de Arrendamiento Urbano\n\nExpediente N° #{$expArriendoCarlos->id_proceso}\nArrendatario: Carlos Mendoza (CC 1030405060)\nInmueble: Apartamento Cabecera Park, Bucaramanga.",
                'estado' => 'Emitido',
                'expediente' => $expArriendoCarlos,
                'plantilla' => $plantillaArriendo,
            ],
        ];

        foreach ($documentosData as $docItem) {
            Documento::firstOrCreate(
                [
                    'titulo' => $docItem['titulo'],
                    'id_proceso' => $docItem['expediente']->id_proceso,
                ],
                [
                    'tipo_documento' => $docItem['tipo_documento'],
                    'contenido' => $docItem['contenido'],
                    'estado' => $docItem['estado'],
                    'fecha_creacion' => now(),
                    'fecha_actualizacion' => now(),
                    'id_plantilla' => $docItem['plantilla']->id_plantilla,
                ]
            );
        }

        // 6. Solicitudes de Contacto
        $solicitudesData = [
            [
                'id_usuario' => $clienteSofia->id_usuario,
                'nombre' => 'Sofía Valdivia',
                'email' => 'sofia.valdivia@urbix.com',
                'tipo' => 'Compra de Inmueble',
                'mensaje' => 'Quisiera confirmar disponibilidad de parqueaderos para visitantes en Altos del Chicó.',
                'estado' => 'Respondida',
                'respuesta' => 'Confirmado: la residencia cuenta con 3 garajes privados cubiertos y bahía exterior para visitantes.',
                'respondida_at' => now()->subDay(),
            ],
            [
                'id_usuario' => $clienteCarlos->id_usuario,
                'nombre' => 'Carlos Mendoza',
                'email' => 'carlos.mendoza@urbix.com',
                'tipo' => 'Asesoría Jurídica',
                'mensaje' => 'Requiero revisión de certificado de tradición y libertad para Cartagena.',
                'estado' => 'En Gestión',
                'respuesta' => null,
                'respondida_at' => null,
            ],
            [
                'id_usuario' => $clienteCamila->id_usuario,
                'nombre' => 'Camila Torres',
                'email' => 'camila.torres@urbix.com',
                'tipo' => 'Compra de Inmueble',
                'mensaje' => 'Deseo conocer opciones de financiación directa o con banco aliado para Casa Colonial La Castellana.',
                'estado' => 'Recibida',
                'respuesta' => null,
                'respondida_at' => null,
            ],
            [
                'id_usuario' => $clienteSofia->id_usuario,
                'nombre' => 'Sofía Valdivia',
                'email' => 'sofia.valdivia@urbix.com',
                'tipo' => 'Consignar Propiedad',
                'mensaje' => 'Gracias por la asesoría sobre el avalúo comercial de mi apartamento en Rosales.',
                'estado' => 'Cerrada',
                'respuesta' => 'Caso cerrado tras entrega de informe de avalúo comercial firmado por nuestro perito.',
                'respondida_at' => now()->subDays(5),
            ],
            [
                'id_usuario' => null,
                'nombre' => 'Laura Jiménez',
                'email' => 'laura.jimenez@correo.com',
                'tipo' => 'Consignar Propiedad',
                'mensaje' => 'Tengo un apartamento de 160 m² en Chapinero Alto para consignar en venta exclusiva con Urbix.',
                'estado' => 'Recibida',
                'respuesta' => null,
                'respondida_at' => null,
            ],
        ];

        foreach ($solicitudesData as $solItem) {
            Solicitud::firstOrCreate(
                [
                    'email' => $solItem['email'],
                    'tipo' => $solItem['tipo'],
                    'mensaje' => $solItem['mensaje'],
                ],
                [
                    'id_usuario' => $solItem['id_usuario'],
                    'nombre' => $solItem['nombre'],
                    'estado' => $solItem['estado'],
                    'respuesta' => $solItem['respuesta'],
                    'respondida_at' => $solItem['respondida_at'],
                ]
            );
        }

        // 8. Chat Directo Administrador <-> Clientes
        $chatSeed = [
            [
                'id_cliente' => $clienteSofia->id_usuario,
                'id_remitente' => $clienteSofia->id_usuario,
                'remitente_rol' => 'Cliente',
                'mensaje' => 'Hola, estoy interesada en Residencia Altos del Chicó. ¿Ya emitieron la promesa de compraventa?',
                'id_inmueble' => null,
                'leido_admin' => true,
                'leido_cliente' => true,
            ],
            [
                'id_cliente' => $clienteSofia->id_usuario,
                'id_remitente' => $admin->id_usuario,
                'remitente_rol' => 'Administrador',
                'mensaje' => '¡Hola Sofía! Sí, ya tienes disponible la Promesa de Compraventa en tu pestaña de Procesos y Documentos. También te comparto la ficha del inmueble.',
                'id_inmueble' => $propChico->id_inmueble,
                'leido_admin' => true,
                'leido_cliente' => false,
            ],
            [
                'id_cliente' => $clienteSofia->id_usuario,
                'id_remitente' => $clienteSofia->id_usuario,
                'remitente_rol' => 'Cliente',
                'mensaje' => 'Perfecto, ¿podemos confirmar la visita de esta semana?',
                'id_inmueble' => null,
                'leido_admin' => false,
                'leido_cliente' => true,
            ],
            [
                'id_cliente' => $clienteCarlos->id_usuario,
                'id_remitente' => $admin->id_usuario,
                'remitente_rol' => 'Administrador',
                'mensaje' => 'Bienvenido Carlos, tu proceso de escrituración para Bocagrande avanza según cronograma.',
                'id_inmueble' => $propBocagrande->id_inmueble,
                'leido_admin' => true,
                'leido_cliente' => false,
            ],
        ];

        foreach ($chatSeed as $msgItem) {
            MensajeChat::firstOrCreate(
                [
                    'id_cliente' => $msgItem['id_cliente'],
                    'remitente_rol' => $msgItem['remitente_rol'],
                    'mensaje' => $msgItem['mensaje'],
                ],
                [
                    'id_remitente' => $msgItem['id_remitente'],
                    'id_inmueble' => $msgItem['id_inmueble'],
                    'leido_admin' => $msgItem['leido_admin'],
                    'leido_cliente' => $msgItem['leido_cliente'],
                ]
            );
        }
    }
}
