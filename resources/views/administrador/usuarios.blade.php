<x-layouts::app title="Usuarios">
    <div class="flex justify-between items-center mb-6">
        <div>
            <flux:heading size="xl" level="1">Usuarios</flux:heading>
            <flux:subheading>Administra los miembros de tu equipo.</flux:subheading>
        </div>

        <flux:modal.trigger name="register-user">
            <flux:button variant="primary" icon="plus">Nuevo Usuario</flux:button>
        </flux:modal.trigger>
    </div>
    <flux:separator variant="subtle" />
    <flux:table>
        <flux:table.columns>
            <flux:table.column>Nombre</flux:table.column>
            <flux:table.column>Correo Electrónico</flux:table.column>
            <flux:table.column>Rol</flux:table.column>
            <flux:table.column>Sucursal</flux:table.column>
            <flux:table.column>Acciones</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach($usuarios as $usuario)
                <flux:table.row :key="$usuario->id">
                    <flux:table.cell class="font-medium">{{ $usuario->name }}</flux:table.cell>
                    <flux:table.cell>{{ $usuario->email }}</flux:table.cell>
                    <flux:table.cell>
                        {{ $usuario->role }}
                    </flux:table.cell>
                    <flux:table.cell>
                        {{ $usuario->sucursal->nombre ?? 'Sin sucursal' }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:button variant="ghost" size="sm" icon="pencil-square" />
                        <flux:button variant="ghost" size="sm" icon="trash" color="red" />
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:modal name="register-user" class="md:w-[30rem] space-y-6">
        <form class="space-y-6" action="{{ route('guardar.usuarios') }}" method="POST">
            @csrf
            <div>
                <flux:heading size="lg">Registrar Usuario</flux:heading>
                <flux:subheading>Completa los datos para crear una nueva cuenta.</flux:subheading>
            </div>

            <flux:input 
                name="name"
                label="Nombre completo" 
                placeholder="Ej. Juan Pérez" 
            />

            <flux:input 
                name="email"
                type="email" 
                label="Correo electrónico" 
                placeholder="juan@ejemplo.com" 
            />

            <flux:input 
                name="password"
                type="password" 
                label="Contraseña" 
            />

            <flux:input 
                name="password_confirmation"
                type="password" 
                label="Confirmar Contraseña" 
            />

             <flux:select name="role" label="Rol del Usuario">
                <flux:select.option value="admin">Administrador</flux:select.option>
                <flux:select.option value="empleado">Empleado</flux:select.option>
                <flux:select.option value="gerente">Gerente</flux:select.option>
            </flux:select>

             <flux:select name="sucursal_id" label="Sucursal" wire:model="sucursal" placeholder="Selecciona una sucursal">
                @foreach($sucursal as $s)
                    <flux:select.option value="{{ $s->id }}">{{ $s->nombre }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" class="ml-2">Guardar Usuario</flux:button>
            </div>

        </form>
    </flux:modal>

    
</x-layouts::app>