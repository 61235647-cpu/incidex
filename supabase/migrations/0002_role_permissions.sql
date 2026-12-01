-- INCIDEX: endurecimiento de permisos por rol.
-- Aplicar una sola vez en Supabase SQL Editor. Es idempotente.

create or replace function public.mi_rol()
returns text
language sql
stable
security definer
set search_path = public
as $$
  select r.codigo
  from public.perfiles p
  join public.roles r on r.id = p.rol_id
  where p.id = auth.uid() and p.activo = true
  limit 1;
$$;

create or replace function public.mi_consultor_id()
returns uuid
language sql
stable
security definer
set search_path = public
as $$
  select p.consultor_id
  from public.perfiles p
  where p.id = auth.uid() and p.activo = true
  limit 1;
$$;

-- Los perfiles se pueden consultar con el alcance existente.
-- Solo ADMIN puede crear o cambiar perfiles/roles; no se permite autoelevarse.
drop policy if exists "perfiles_insert_admin" on public.perfiles;
create policy "perfiles_insert_admin" on public.perfiles
  for insert to authenticated
  with check (public.mi_rol() = 'admin');

drop policy if exists "perfiles_update_admin" on public.perfiles;
create policy "perfiles_update_admin" on public.perfiles
  for update to authenticated
  using (public.mi_rol() = 'admin')
  with check (public.mi_rol() = 'admin');

-- Incidencias: administradores y supervisores ven todas.
-- Consultores solo ven las asignadas a su ficha o las que ellos registraron.
drop policy if exists "incidencias_insert_authenticated" on public.incidencias;
create policy "incidencias_insert_scoped" on public.incidencias
  for insert to authenticated
  with check (
    reportado_por = auth.uid()
    and (
      public.mi_rol() in ('admin', 'supervisor')
      or consultor_id is not distinct from public.mi_consultor_id()
    )
  );

drop policy if exists "incidencias_update_managers" on public.incidencias;
create policy "incidencias_update_managers" on public.incidencias
  for update to authenticated
  using (public.mi_rol() in ('admin', 'supervisor'))
  with check (public.mi_rol() in ('admin', 'supervisor'));

-- Consultores y diseños: gestión operativa solo para admin/supervisor.
drop policy if exists "consultores_manage_admin_supervisor" on public.consultores;
create policy "consultores_manage_admin_supervisor" on public.consultores
  for all to authenticated
  using (public.mi_rol() in ('admin', 'supervisor'))
  with check (public.mi_rol() in ('admin', 'supervisor'));

drop policy if exists "disenos_select_authenticated" on public.disenos;
create policy "disenos_select_scoped" on public.disenos
  for select to authenticated
  using (
    public.mi_rol() in ('admin', 'supervisor')
    or responsable_id = auth.uid()
    or created_by = auth.uid()
  );

drop policy if exists "disenos_manage_admin_supervisor" on public.disenos;
create policy "disenos_manage_admin_supervisor" on public.disenos
  for all to authenticated
  using (public.mi_rol() in ('admin', 'supervisor'))
  with check (public.mi_rol() in ('admin', 'supervisor'));

-- Los consultores pueden añadir comentarios, pero no registrar cambios de estado.
drop policy if exists "seguimientos_insert_scoped" on public.seguimientos;
create policy "seguimientos_insert_scoped" on public.seguimientos
  for insert to authenticated
  with check (
    usuario_id = auth.uid()
    and exists (
      select 1
      from public.incidencias i
      where i.id = incidencia_id
        and (
          public.mi_rol() in ('admin', 'supervisor')
          or i.consultor_id = public.mi_consultor_id()
          or i.reportado_por = auth.uid()
        )
    )
    and (
      public.mi_rol() in ('admin', 'supervisor')
      or (
        tipo = 'comentario'
        and estado_anterior_id is null
        and estado_nuevo_id is null
      )
    )
  );

-- Un archivo solo se registra si el usuario tiene acceso a esa incidencia.
drop policy if exists "archivos_insert_own" on public.archivos;
create policy "archivos_insert_scoped" on public.archivos
  for insert to authenticated
  with check (
    subido_por = auth.uid()
    and incidencia_id is not null
    and exists (
      select 1
      from public.incidencias i
      where i.id = incidencia_id
        and (
          public.mi_rol() in ('admin', 'supervisor')
          or i.consultor_id = public.mi_consultor_id()
          or i.reportado_por = auth.uid()
        )
    )
  );

-- No se otorgan permisos de eliminación ni de modificación de incidencias
-- a consultores. La protección de Storage se configurará al habilitar el
-- bucket privado de evidencias.
