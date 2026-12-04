const WHATSAPP_NUMBER = "966548295936";

const allowedOrigins = new Set([
  "https://store1-7m5q.vercel.app",
  "https://store1-7m5q-algmaly771-6942.vercel.app",
  "https://store1-7m5q-git-main-algmaly771-6942.vercel.app",
  "https://kyanik010.github.io",
  "https://sadtv-store.netlify.app"
]);

const corsHeaders = {
  "Access-Control-Allow-Methods": "POST, OPTIONS",
  "Access-Control-Allow-Headers": "authorization, x-client-info, apikey, content-type",
  "Vary": "Origin",
  "Content-Type": "application/json; charset=utf-8",
  "Cache-Control": "no-store"
};

Deno.serve(async (req: Request) => {
  const origin = req.headers.get("origin") ?? "";
  if (origin && !allowedOrigins.has(origin)) {
    return new Response(JSON.stringify({ error: "origin_not_allowed" }), {
      status: 403,
      headers: corsHeaders
    });
  }

  const headers = {
    ...corsHeaders,
    ...(origin ? { "Access-Control-Allow-Origin": origin } : {})
  };

  if (req.method === "OPTIONS") {
    return new Response(null, { status: 204, headers });
  }

  if (req.method !== "POST") {
    return new Response(JSON.stringify({ error: "method_not_allowed" }), {
      status: 405,
      headers
    });
  }

  return new Response(JSON.stringify({ number: WHATSAPP_NUMBER }), {
    status: 200,
    headers
  });
});
