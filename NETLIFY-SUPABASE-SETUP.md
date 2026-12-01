# INCIDEX: preparación para Netlify + Supabase

Esta rama prepara una migración progresiva desde PHP/MySQL a Netlify Functions + Supabase (PostgreSQL).

## Estado

- La interfaz actual se conserva sin reemplazar archivos existentes.
- `netlify.toml` configura publicación desde la raíz y funciones en `netlify/functions`.
- `netlify/functions/health.js` añade una ruta de comprobación básica.
- `supabase/migrations/0001_initial_schema.sql` contiene el esquema inicial PostgreSQL y políticas RLS de partida.
- Los archivos PHP y el esquema MySQL original se mantienen como respaldo en esta rama.

## Estructura nueva

```text
netlify/
  functions/
    health.js
supabase/
  migrations/
    0001_initial_schema.sql
netlify.toml
package.json
NETLIFY-SUPABASE-SETUP.md
```

## Próximos pasos

1. Crear un proyecto Supabase y ejecutar la migración desde SQL Editor.
2. Revisar y endurecer las políticas RLS con pruebas por rol antes de usar datos reales.
3. Configurar variables de entorno en Netlify. Nunca guardar claves privadas en Git.
4. Implementar autenticación y endpoints de incidencias, consultores, diseños, reportes y seguimiento.
5. Adaptar la interfaz para consumir esos endpoints y probar el despliegue.

## Variables previstas

- `SUPABASE_URL`
- `SUPABASE_ANON_KEY` (puede utilizarse en el cliente con RLS correctamente configurado).
- `SUPABASE_SERVICE_ROLE_KEY` (solo para funciones servidor que lo necesiten; nunca exponerla al navegador).

No hay conexión real a Supabase ni despliegue en Netlify todavía. La función `/api/health` solo verifica que Netlify Functions responde.
