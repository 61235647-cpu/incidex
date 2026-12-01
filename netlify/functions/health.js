/**
 * Endpoint básico para comprobar que Netlify Functions está desplegando.
 * No consulta bases de datos ni expone variables de entorno.
 */
export default async () => {
  return new Response(
    JSON.stringify({
      ok: true,
      service: "INCIDEX API",
      status: "preparado",
      timestamp: new Date().toISOString()
    }),
    {
      status: 200,
      headers: {
        "content-type": "application/json; charset=utf-8",
        "cache-control": "no-store"
      }
    }
  );
};
