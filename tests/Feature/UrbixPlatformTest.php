<?php

use App\Mail\RecomendacionesInmueblesMail;
use App\Models\AuditoriaActividad;
use App\Models\Documento;
use App\Models\Inmueble;
use App\Models\MensajeChat;
use App\Models\Notificacion;
use App\Models\Plantilla;
use App\Models\PreferenciaUsuario;
use App\Models\Rol;
use App\Models\Solicitud;
use App\Models\Usuario;
use App\Models\Visita;
use Database\Seeders\UrbixSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    $this->seed(UrbixSeeder::class);
});

it('renders the urbix home page with unified login and client-only registration', function (): void {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('URBIX')
        ->assertSee('Portafolio Urbix')
        ->assertSee('Residencia Altos del Chicó')
        ->assertSee('Ingresar')
        ->assertSee('Crear Cuenta')
        ->assertSee('Inmuebles Destacados')
        ->assertDontSee('Acceso Administrador')
        ->assertDontSee('Crear Cuenta Administrador')
        ->assertDontSee('Portal Empresas')
        ->assertDontSee('Proyecto Villa Santos En Borrador')
        ->assertDontSee('Autocompletar Demo')
        ->assertDontSee('fillDemoCredentials')
        ->assertDontSee('MySQL')
        ->assertDontSee('Homebit')
        ->assertDontSee('HOMEBIT');
});

it('shows active session summary on the home page when logged in', function (): void {
    $cliente = Usuario::where('correo', 'sofia.valdivia@urbix.com')->firstOrFail();

    $this->actingAs($cliente)
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Sesión activa: Sofía Valdivia (Cliente)')
        ->assertSee('Ir al Panel de Cliente');
});

it('serves the cities api endpoint with filtering', function (): void {
    $all = $this->getJson(route('api.ciudades'));
    $all->assertOk()
        ->assertJsonFragment(['Bogotá'])
        ->assertJsonFragment(['Medellín'])
        ->assertJsonFragment(['Cartagena']);

    $filtered = $this->getJson(route('api.ciudades', ['q' => 'med']));
    $filtered->assertOk()
        ->assertJsonFragment(['Medellín'])
        ->assertJsonMissing(['Bogotá']);
});

it('registers only clients publicly and blocks public administrator registration', function (): void {
    $blockedAdminReg = $this->post(route('auth.register'), [
        'account_type' => 'Administrador',
        'nombres' => 'Lucía',
        'apellidos' => 'Pardo',
        'tipo_doc' => 'CC',
        'n_doc' => '1090807060',
        'telefono' => '3157778899',
        'email' => 'lucia.admin@urbix.com',
        'password' => 'Urbix2026*',
    ]);

    $blockedAdminReg->assertSessionHasErrors('account_type');
    $this->assertGuest();
    expect(Usuario::where('correo', 'lucia.admin@urbix.com')->exists())->toBeFalse();

    $clientResponse = $this->post(route('auth.register'), [
        'account_type' => 'Cliente',
        'nombres' => 'Andrés',
        'apellidos' => 'Ramírez',
        'tipo_doc' => 'CC',
        'n_doc' => '1040506070',
        'telefono' => '3105559988',
        'email' => 'andres.ramirez@urbix.com',
        'password' => 'Urbix2026*',
    ]);

    $clientResponse->assertRedirect(route('cliente.dashboard'));
    $this->assertAuthenticated();

    $cliente = Usuario::where('correo', 'andres.ramirez@urbix.com')->firstOrFail();
    expect($cliente->isClient())->toBeTrue();
    expect($cliente->isAdmin())->toBeFalse();
});

it('authenticates from a single unified login and routes automatically by role', function (): void {
    $wrongPassword = $this->post(route('auth.login'), [
        'email' => 'admin@urbix.com',
        'password' => 'wrong-password',
    ]);

    $wrongPassword->assertRedirect(route('home'))->assertSessionHas('error');
    $this->assertGuest();

    $inactive = $this->post(route('auth.login'), [
        'email' => 'inactivo@urbix.com',
        'password' => 'Urbix2026*',
    ]);

    $inactive->assertRedirect(route('home'))->assertSessionHas('error');
    $this->assertGuest();

    $clientLogin = $this->post(route('auth.login'), [
        'email' => 'sofia.valdivia@urbix.com',
        'password' => 'Urbix2026*',
    ]);

    $clientLogin->assertRedirect(route('cliente.dashboard'));
    $this->assertAuthenticated();

    $this->post(route('auth.logout'));

    $adminLogin = $this->post(route('auth.login'), [
        'email' => 'admin@urbix.com',
        'password' => 'Urbix2026*',
    ]);

    $adminLogin->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticated();
});

it('supports full client panel workflows: profile, visits, processes, and chat', function (): void {
    $cliente = Usuario::where('correo', 'sofia.valdivia@urbix.com')->firstOrFail();
    $inmueble = Inmueble::firstOrFail();

    $this->actingAs($cliente)
        ->get(route('cliente.dashboard'))
        ->assertOk()
        ->assertSee('Sofía Valdivia')
        ->assertSee('Chat con Asesor')
        ->assertDontSee('Simulador de Crédito')
        ->assertDontSee('MySQL');

    $this->actingAs($cliente)
        ->postJson(route('cliente.chat.store'), [
            'mensaje' => 'Hola asesor, quiero confirmar los papeles del inmueble.',
        ])
        ->assertCreated();

    expect(
        MensajeChat::where('id_cliente', $cliente->id_usuario)
            ->where('mensaje', 'Hola asesor, quiero confirmar los papeles del inmueble.')
            ->exists()
    )->toBeTrue();

    $this->actingAs($cliente)
        ->patch(route('perfil.update'), [
            'nombre' => 'Sofía Elena',
            'apellido' => 'Valdivia',
            'telefono' => '3009990000',
            'tipo_documento' => 'CC',
            'n_documento' => '1020304050',
        ])
        ->assertSessionHas('success');

    expect($cliente->fresh()->nombre)->toBe('Sofía Elena');

    $this->actingAs($cliente)
        ->patch(route('perfil.password'), [
            'current_password' => 'Urbix2026*',
            'password' => 'NewUrbix2026*',
            'password_confirmation' => 'NewUrbix2026*',
        ])
        ->assertSessionHas('success');

    $this->actingAs($cliente)
        ->post(route('procesos.store'), [
            'id_inmueble' => $inmueble->id_inmueble,
            'modalidad' => 'Compra',
        ])
        ->assertSessionHas('success');

    $this->actingAs($cliente)
        ->post(route('visitas.store'), [
            'id_inmueble' => $inmueble->id_inmueble,
            'fecha' => now()->addDays(2)->toDateString(),
            'hora' => '11:00 AM',
            'notas' => 'Mañana',
        ])
        ->assertSessionHas('success');

    $visita = Visita::where('id_usuario', $cliente->id_usuario)->latest('id_visita')->firstOrFail();

    $this->actingAs($cliente)
        ->patch(route('visitas.reschedule', $visita), [
            'fecha' => now()->addDays(4)->toDateString(),
            'hora' => '02:00 PM',
        ])
        ->assertSessionHas('success');

    expect($visita->fresh()->fecha_visita->format('H:i'))->toBe('14:00');

    $this->actingAs($cliente)
        ->patch(route('visitas.cancel', $visita))
        ->assertSessionHas('success');

    expect($visita->fresh()->estado)->toBe('Cancelada');
});

it('supports admin panel operations: properties CRUD, chat with clients, legal documents, users, and inquiries', function (): void {
    $admin = Usuario::where('correo', 'admin@urbix.com')->firstOrFail();
    $cliente = Usuario::where('correo', 'sofia.valdivia@urbix.com')->firstOrFail();
    $otroCliente = Usuario::where('correo', 'carlos.mendoza@urbix.com')->firstOrFail();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Gestión Operativa Urbix')
        ->assertSee('Chat con Clientes')
        ->assertSee('Documentos Legales')
        ->assertDontSee('Simulaciones de Crédito')
        ->assertDontSee('MySQL');

    // Admin creates (with uploaded image files), edits, publishes/drafts, and deletes a property
    Storage::fake('public');
    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $coverFile = UploadedFile::fake()->createWithContent('portada.png', $tinyPng);
    $galleryFile = UploadedFile::fake()->createWithContent('galeria.png', $tinyPng);

    $this->actingAs($admin)
        ->post(route('admin.inmuebles.store'), [
            'titulo' => 'Torre Urbix Suite',
            'tipo' => 'Apartamento',
            'ciudad' => 'Medellín',
            'direccion' => 'Calle 8 # 40 - 15',
            'precio' => 820000000,
            'area_m2' => 140,
            'habitaciones' => 3,
            'banos' => 3,
            'garajes' => 2,
            'estado' => 'Borrador',
            'foto_archivo' => $coverFile,
            'galeria_archivos' => [$galleryFile],
            'descripcion' => 'Apartamento de lujo con vista panorámica.',
        ])
        ->assertSessionHas('success');

    $prop = Inmueble::where('titulo', 'Torre Urbix Suite')->firstOrFail();
    expect($prop->fotografias()->count())->toBe(2);
    expect($prop->fotografias()->first()->url)->toStartWith('storage/inmuebles/');

    $this->actingAs($admin)
        ->patch(route('admin.inmuebles.toggle-status', $prop), [
            'nuevo_estado' => 'Arrendado',
        ])
        ->assertSessionHas('success');
    expect($prop->fresh()->estado)->toBe('Arrendado');

    $this->actingAs($admin)
        ->patch(route('admin.inmuebles.toggle-status', $prop), [
            'nuevo_estado' => 'Disponible',
        ])
        ->assertSessionHas('success');
    expect($prop->fresh()->estado)->toBe('Disponible');

    $this->actingAs($admin)
        ->put(route('admin.inmuebles.update', $prop), [
            'titulo' => 'Torre Urbix Suite Editada',
            'tipo' => 'Apartamento',
            'ciudad' => 'Medellín',
            'direccion' => 'Calle 8 # 40 - 15',
            'precio' => 850000000,
            'estado' => 'Disponible',
            'descripcion' => 'Descripción editada.',
        ])
        ->assertSessionHas('success');
    expect($prop->fresh()->titulo)->toBe('Torre Urbix Suite Editada');
    expect($prop->fresh()->fotografias()->count())->toBe(2);

    $this->actingAs($admin)
        ->delete(route('admin.inmuebles.destroy', $prop))
        ->assertSessionHas('success');
    expect(Inmueble::find($prop->id_inmueble))->toBeNull();

    // Admin chats with client, gets that client's WhatsApp link, and shares a property
    $this->actingAs($admin)
        ->getJson(route('admin.chat.messages', $otroCliente))
        ->assertOk()
        ->assertJsonPath('cliente.id_usuario', $otroCliente->id_usuario)
        ->assertJsonFragment(['whatsapp_url' => 'https://wa.me/57'.$otroCliente->telefono.'?text='.rawurlencode('Hola '.$otroCliente->nombreCompleto().', te escribimos desde Urbix.')]);

    $firstProp = Inmueble::firstOrFail();
    $this->actingAs($admin)
        ->postJson(route('admin.chat.store', $cliente), [
            'mensaje' => 'Te envío la ficha técnica solicitada.',
            'id_inmueble' => $firstProp->id_inmueble,
        ])
        ->assertCreated();

    $this->actingAs($cliente)
        ->getJson(route('cliente.chat.index'))
        ->assertOk()
        ->assertJsonFragment(['mensaje' => 'Te envío la ficha técnica solicitada.']);

    // Non-admin cannot create another administrator
    $this->actingAs($cliente)
        ->post(route('admin.usuarios.store'), [
            'rol' => 'Administrador',
            'nombre' => 'Intruso',
            'apellido' => 'Test',
            'tipo_documento' => 'CC',
            'n_documento' => '1099880000',
            'telefono' => '3120000000',
            'correo' => 'intruso@urbix.com',
            'password' => 'Urbix2026*',
        ])
        ->assertRedirect(route('home'));
    expect(Usuario::where('correo', 'intruso@urbix.com')->exists())->toBeFalse();

    // Admin creates user (Cliente/Admin only)
    $this->actingAs($admin)
        ->post(route('admin.usuarios.store'), [
            'rol' => 'Administrador',
            'nombre' => 'Luis',
            'apellido' => 'Mora',
            'tipo_documento' => 'CC',
            'n_documento' => '1099887766',
            'telefono' => '3120001122',
            'correo' => 'luis.admin@urbix.com',
            'password' => 'Urbix2026*',
        ])
        ->assertSessionHas('success');

    $newAdmin = Usuario::where('correo', 'luis.admin@urbix.com')->firstOrFail();
    expect($newAdmin->isAdmin())->toBeTrue();

    $solicitud = Solicitud::firstOrFail();
    $this->actingAs($admin)
        ->patch(route('admin.solicitudes.update', $solicitud), [
            'estado' => 'Respondida',
            'respuesta' => 'Te contactamos con nuestro asesor patrimonial.',
        ])
        ->assertSessionHas('success');

    expect($solicitud->fresh()->estado)->toBe('Respondida');

    $expediente = $cliente->expedientes()->firstOrFail();
    $this->actingAs($admin)
        ->patch(route('admin.expedientes.update-status', $expediente), [
            'estado' => 'Aprobado',
            'observacion_admin' => 'Documentos revisados, pasando a etapa de aprobación.',
        ])
        ->assertSessionHas('success');

    expect($expediente->fresh()->estado)->toBe('Aprobado');
    expect($expediente->fresh()->observacion_admin)->toBe('Documentos revisados, pasando a etapa de aprobación.');

    // Client sees process progress & admin observation and receives notification
    $this->actingAs($cliente)
        ->get(route('cliente.dashboard'))
        ->assertOk()
        ->assertSee('Seguimiento de mis Procesos con el Administrador')
        ->assertSee('Documentos revisados, pasando a etapa de aprobación.');

    expect(
        Notificacion::where('id_usuario', $cliente->id_usuario)
            ->where('tipo', 'proceso')
            ->exists()
    )->toBeTrue();

    // Admin creates legal document directly for client + property and downloads direct PDF
    $plantilla = Plantilla::firstOrFail();
    $this->actingAs($admin)
        ->post(route('admin.documentos.store-direct'), [
            'id_usuario' => $cliente->id_usuario,
            'id_inmueble' => $firstProp->id_inmueble,
            'id_plantilla' => $plantilla->id_plantilla,
            'tipo_proceso' => 'Compra',
            'titulo' => 'Promesa Directa Admin',
            'notas' => 'Cláusula especial de entrega inmediata.',
        ])
        ->assertRedirect(route('admin.dashboard', ['tab' => 'documentos']));

    $documento = Documento::where('titulo', 'Promesa Directa Admin')->firstOrFail();

    $this->actingAs($admin)->get(route('documentos.show', $documento))->assertOk()->assertSee('Promesa Directa Admin');
    $this->actingAs($cliente)->get(route('documentos.show', $documento))->assertOk()->assertSee('Cláusula especial de entrega inmediata.');
    $this->actingAs($otroCliente)->get(route('documentos.show', $documento))->assertForbidden();

    $pdfResponse = $this->actingAs($admin)->get(route('documentos.pdf', $documento));
    $pdfResponse->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect($pdfResponse->getContent())->toStartWith('%PDF-1.4');

    // Tracking views & searches + opportunity alert + analytics + reports + recommendations email + audit log
    $this->actingAs($cliente)->postJson(route('api.inmuebles.track-view', $firstProp))->assertOk();
    $this->actingAs($cliente)->postJson(route('api.inmuebles.track-view', $firstProp))->assertOk();
    $this->actingAs($cliente)->postJson(route('api.inmuebles.track-view', $firstProp))->assertOk();
    $this->actingAs($cliente)->postJson(route('api.preferencias.search'), [
        'ciudad' => 'Bogotá',
        'tipo_inmueble' => 'Casa',
        'presupuesto_max' => 1500000000,
    ])->assertOk();

    expect(PreferenciaUsuario::where('id_usuario', $cliente->id_usuario)->count())->toBeGreaterThanOrEqual(4);
    expect(Notificacion::where('id_usuario', $admin->id_usuario)->where('tipo', 'oportunidad')->exists())->toBeTrue();

    $this->actingAs($admin)->getJson(route('admin.clientes.historial', $cliente))->assertOk()->assertJsonPath('cliente.id_usuario', $cliente->id_usuario);

    $this->actingAs($admin)->get(route('admin.reportes.csv'))->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    $reportPdf = $this->actingAs($admin)->get(route('admin.reportes.pdf'));
    $reportPdf->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect($reportPdf->getContent())->toStartWith('%PDF-1.4');
    $this->actingAs($admin)->get(route('admin.respaldos.export'))->assertOk();

    Mail::fake();
    $this->actingAs($admin)->post(route('admin.clientes.recomendar', $cliente))->assertRedirect(route('admin.dashboard', ['tab' => 'analitica']));
    Mail::assertSent(RecomendacionesInmueblesMail::class);

    expect(AuditoriaActividad::count())->toBeGreaterThan(0);

    // Strictly 2 roles: Cliente and Administrador
    expect(Rol::count())->toBe(2);
});
