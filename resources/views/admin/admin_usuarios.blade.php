<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios y Cuentas — Plataforma de Eventos Académicos</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('CSS/admin_usuarios.css') }}">
</head>
<body>
<header class="topbar">
    <div class="topbar-left">
        <button id="btnToggleSidebar" class="menu-toggle" type="button" aria-label="Alternar menú lateral" aria-controls="sidebarPanel" aria-expanded="true">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <div class="brand">
            <span class="brand-icon material-symbols-outlined">school</span>
            <span class="brand-title">Plataforma de Eventos Académicos</span>
        </div>
    </div>
    <div class="topbar-right">
        <div class="user-pill">
            <span class="user-icon material-symbols-outlined">person</span>
            <span class="user-details"><strong>{{ auth()->user()->nombre }}</strong><small>Administrador</small></span>
        </div>
        <span class="topbar-divider" aria-hidden="true"></span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout"><span class="material-symbols-outlined">logout</span><span>Cerrar sesión</span></button>
        </form>
    </div>
</header>
<div class="layout">
    <!-- Navegación lateral -->

    <aside class="sidebar" id="sidebarPanel">
    <div>
        <div class="sidebar-section-title">Navegación Principal</div>
        <ul class="nav-list">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">calendar_month</span><span>Eventos</span>
                </a>
            </li>
            <li>
                <a href="{{ route('usuarios.index') }}"
                   class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">group</span><span>Usuarios</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reportes.index') }}"
                   class="nav-link {{ request()->routeIs('admin.reportes.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">analytics</span><span>Reportes</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-verified"><span class="material-symbols-outlined">verified_user</span><span>Portal Oficial Verificado</span></div>
        <p>© {{ date('Y') }} Plataforma de Eventos Académicos</p>
    </div>
</aside>

    <!-- Contenedor principal -->
    <div class="main-wrapper" id="mainWrapper">
        <main class="content">
            <div class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Administración</a>
                <span class="material-symbols-outlined">chevron_right</span>
                <strong>Gestión de Usuarios y Cuentas</strong>
            </div>

            <div class="page-header">
                <div>
                    <h1 class="page-title">Gestión de Usuarios y Cuentas</h1>
                    <p class="page-subtitle">Administra las cuentas de acceso, roles asignados y credenciales de la plataforma.</p>
                </div>
                <div class="header-actions">
                    <button type="button" id="btnToggleCrear" class="btn btn-primary">
                        + Nuevo usuario
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Revisa los datos ingresados:</strong>
                    <ul class="validation-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tarjetas de resumen -->
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Usuarios</div>
                    <div class="stat-value">{{ number_format($totalUsuarios) }}</div>
                    <div class="stat-meta">Cuentas registradas en el sistema</div>
                </div>

                @foreach ($roles as $rol)
                    <div class="stat-card">
                        <div class="stat-label">{{ $rol->nombre }}</div>
                        <div class="stat-value">{{ number_format($conteosPorRol[$rol->id_rol] ?? 0) }}</div>
                        <div class="stat-meta">{{ $rol->descripcion ?: 'Rol académico del sistema' }}</div>
                    </div>
                @endforeach
            </section>

            <!-- Panel para crear usuario -->
            <section id="panelCrearUsuario" class="panel-card {{ $errors->any() && !old('_editar_id') ? '' : 'hidden' }}">
                <div class="panel-header">
                    <h2 class="panel-title">Registrar Nuevo Usuario</h2>
                    <button type="button" id="btnCerrarCrear" class="btn btn-secondary btn-sm">Cerrar</button>
                </div>
                <form action="{{ route('usuarios.store') }}" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="crear_nombre">Nombre completo</label>
                            <input type="text" id="crear_nombre" name="nombre" class="input-control"
                                   value="{{ old('nombre') }}" required maxlength="100">
                        </div>

                        <div class="form-group">
                            <label for="crear_correo">Correo electrónico</label>
                            <input type="email" id="crear_correo" name="correo" class="input-control"
                                   value="{{ old('correo') }}" required maxlength="120">
                        </div>

                        <div class="form-group">
                            <label for="crear_id_rol">Rol</label>
                            <select id="crear_id_rol" name="id_rol" class="select-control" required>
                                <option value="">Selecciona un rol</option>
                                @foreach ($roles as $rol)
                                    <option value="{{ $rol->id_rol }}" {{ (string) old('id_rol') === (string) $rol->id_rol ? 'selected' : '' }}>
                                        {{ $rol->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="crear_contrasena">Contraseña</label>
                            <input type="password" id="crear_contrasena" name="contrasena" class="input-control"
                                   required minlength="8" maxlength="255">
                        </div>

                        <div class="form-group">
                            <label for="crear_estado">Estado</label>
                            <select id="crear_estado" name="estado" class="select-control">
                                <option value="1" {{ old('estado', '1') == '1' ? 'selected' : '' }}>Activo</option>
                                <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" id="btnCancelarCrear" class="btn btn-secondary">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar usuario</button>
                    </div>
                </form>
            </section>

            <!-- Panel para editar usuario -->
            <section id="panelEditarUsuario" class="panel-card hidden">
                <div class="panel-header">
                    <h2 class="panel-title">Editar Usuario</h2>
                    <button type="button" id="btnCerrarEditar" class="btn btn-secondary btn-sm">Cerrar</button>
                </div>
                <form id="formEditarUsuario" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="editar_nombre">Nombre completo</label>
                            <input type="text" id="editar_nombre" name="nombre" class="input-control" required maxlength="100">
                        </div>

                        <div class="form-group">
                            <label for="editar_correo">Correo electrónico</label>
                            <input type="email" id="editar_correo" name="correo" class="input-control" required maxlength="120">
                        </div>

                        <div class="form-group">
                            <label for="editar_id_rol">Rol</label>
                            <select id="editar_id_rol" name="id_rol" class="select-control" required>
                                @foreach ($roles as $rol)
                                    <option value="{{ $rol->id_rol }}">{{ $rol->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="editar_contrasena">Nueva contraseña (opcional)</label>
                            <input type="password" id="editar_contrasena" name="contrasena" class="input-control"
                                   minlength="8" maxlength="255" placeholder="Déjala vacía para mantener la actual">
                        </div>

                        <div class="form-group">
                            <label for="editar_estado">Estado</label>
                            <select id="editar_estado" name="estado" class="select-control">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" id="btnCancelarEditar" class="btn btn-secondary">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Actualizar usuario</button>
                    </div>
                </form>
            </section>

            <!-- Filtros y búsqueda -->
            <section class="filter-card">
                <form action="{{ route('usuarios.index') }}" method="GET" class="filter-form">
                    <input type="text"
                           name="buscar"
                           class="input-control"
                           placeholder="Buscar por nombre o correo..."
                           value="{{ request('buscar') }}">

                    <select name="rol" class="select-control">
                        <option value="">Rol: Todos los roles</option>
                        @foreach ($roles as $rol)
                            <option value="{{ $rol->id_rol }}" {{ (string) request('rol') === (string) $rol->id_rol ? 'selected' : '' }}>
                                {{ $rol->nombre }}
                            </option>
                        @endforeach
                    </select>

                    <select name="estado" class="select-control">
                        <option value="">Estado: Todos los estados</option>
                        <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivo</option>
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                        @if (request()->hasAny(['buscar', 'rol', 'estado']))
                            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Limpiar</a>
                        @endif
                    </div>
                </form>
            </section>

            <!-- Tabla de usuarios -->
            <section class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                        <tr>
                            <th>Usuario / Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Registro</th>
                            <th>Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($usuarios as $usuario)
                            @php
                                $partes = preg_split('/\s+/', trim($usuario->nombre));
                                $iniciales = strtoupper(
                                    substr($partes[0] ?? '', 0, 1) . substr($partes[1] ?? ($partes[0] ?? ''), 0, 1)
                                );
                                $urlUpdate = route('usuarios.update', $usuario->id_usuario);
                                $urlDelete = route('usuarios.destroy', $usuario->id_usuario);
                            @endphp
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <span class="avatar">{{ $iniciales ?: 'US' }}</span>
                                        <div>
                                            <div class="user-name">{{ $usuario->nombre }}</div>
                                            <div class="user-sub">ID #{{ $usuario->id_usuario }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $usuario->correo }}</td>
                                <td>
                                    <span class="badge badge-rol">{{ $usuario->rol?->nombre ?? 'Sin rol' }}</span>
                                </td>
                                <td>
                                    @if ($usuario->estado)
                                        <span class="badge badge-activo">Activo</span>
                                    @else
                                        <span class="badge badge-inactivo">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="user-sub">
                                        {{ $usuario->created_at ? $usuario->created_at->format('d M Y') : '—' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <button type="button"
                                                class="btn btn-secondary btn-sm btn-editar-usuario"
                                                data-id="{{ $usuario->id_usuario }}"
                                                data-nombre="{{ $usuario->nombre }}"
                                                data-correo="{{ $usuario->correo }}"
                                                data-rol="{{ $usuario->id_rol }}"
                                                data-estado="{{ $usuario->estado ? '1' : '0' }}"
                                                data-url="{{ $urlUpdate }}">
                                            Editar
                                        </button>

                                        <form action="{{ route('usuarios.estado', $usuario->id_usuario) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary btn-sm">
                                                {{ $usuario->estado ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>

                                        @if (!auth()->check() || (int) auth()->user()->id_usuario !== (int) $usuario->id_usuario)
                                            <button type="button"
                                                    class="btn btn-secondary btn-sm btn-delete-trigger btn-eliminar-usuario"
                                                    data-nombre="{{ $usuario->nombre }}"
                                                    data-correo="{{ $usuario->correo }}"
                                                    data-url="{{ $urlDelete }}">
                                                Eliminar
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-cell">
                                    No se encontraron usuarios con los filtros seleccionados.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($usuarios->total() > 0)
                    <div class="table-footer">
                        <div>
                            Mostrando <strong>{{ $usuarios->firstItem() }}</strong> a
                            <strong>{{ $usuarios->lastItem() }}</strong> de
                            <strong>{{ $usuarios->total() }}</strong> usuarios registrados
                        </div>

                        <div class="pagination-links">
                            <a href="{{ $usuarios->previousPageUrl() ?? '#' }}"
                               class="page-btn {{ $usuarios->onFirstPage() ? 'disabled' : '' }}">
                                Anterior
                            </a>

                            @for ($page = 1; $page <= $usuarios->lastPage(); $page++)
                                <a href="{{ $usuarios->url($page) }}"
                                   class="page-btn {{ $page === $usuarios->currentPage() ? 'active' : '' }}">
                                    {{ $page }}
                                </a>
                            @endfor

                            <a href="{{ $usuarios->nextPageUrl() ?? '#' }}"
                               class="page-btn {{ $usuarios->hasMorePages() ? '' : 'disabled' }}">
                                Siguiente
                            </a>
                        </div>
                    </div>
                @endif
            </section>

            <!-- Bloque de confirmación de eliminación -->
            <section id="panelConfirmarEliminar" class="panel-card confirm-box hidden">
                <div class="panel-header">
                    <h2 class="panel-title panel-title-danger">¿Eliminar cuenta de usuario?</h2>
                    <span class="badge badge-inactivo">Verificación</span>
                </div>
                <p id="textoConfirmacionEliminar" class="confirm-text">
                    Selecciona un usuario para confirmar la eliminación de su cuenta.
                </p>
                <div class="confirm-note">
                    Esta acción eliminará el registro de la cuenta en la base de datos y no podrá deshacerse.
                </div>
                <form id="formEliminarUsuario" method="POST" class="form-actions">
                    @csrf
                    @method('DELETE')
                    <button type="button" id="btnCancelarEliminar" class="btn btn-secondary">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Confirmar eliminación</button>
                </form>
            </section>
        </main>
    </div>
</div>

<script src="{{ asset('JS/admin_usuarios.js') }}"></script>
</body>
</html>
