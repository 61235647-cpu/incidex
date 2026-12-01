/**
 * Devuelve únicamente la URL y la clave pública de Supabase.
 * Nunca expone SUPABASE_SERVICE_ROLE_KEY.
 */
export default async () => {
  const url = process.env.SUPABASE_URL;
  const anonKey = process.env.SUPABASE_ANON_KEY || process.env.SUPABASE_PUBLISHABLE_KEY;

  if (!url || !anonKey) {
    return new Response(
      JSON.stringify({
        error: "Falta configurar SUPABASE_URL y SUPABASE_ANON_KEY en las variables de entorno de Netlify."
      }),
      {
        status: 503,
        headers: {
          "content-type": "application/json; charset=utf-8",
          "cache-control": "no-store"
        }
      }
    );
  }

  return new Response(JSON.stringify({ url, anonKey }), {
    status: 200,
    headers: {
      "content-type": "application/json; charset=utf-8",
      "cache-control": "no-store"
    }
  });
};
