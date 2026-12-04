import { createClient } from "https://esm.sh/@supabase/supabase-js@2";

const allowedOrigins = new Set([
  "https://sadtv-store.netlify.app",
  "https://kyanik010.github.io"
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
  const allowedOrigin = allowedOrigins.has(origin) ? origin : "https://sadtv-store.netlify.app";
  const headers = {
    ...corsHeaders,
    "Access-Control-Allow-Origin": allowedOrigin
  };

  if (origin && !allowedOrigins.has(origin)) {
    return new Response(JSON.stringify({ error: "origin_not_allowed" }), {
      status: 403, headers
    });
  }

  if (req.method === "OPTIONS") {
    return new Response(null, { status: 204, headers });
  }
  if (req.method !== "POST") {
    return new Response(JSON.stringify({ error: "method_not_allowed" }), {
      status: 405, headers
    });
  }

  const supabaseUrl = Deno.env.get("SUPABASE_URL");
  const serviceRoleKey = Deno.env.get("SUPABASE_SERVICE_ROLE_KEY");
  if (!supabaseUrl || !serviceRoleKey) {
    console.error("Missing server-side Supabase configuration.");
    return new Response(JSON.stringify({ error: "server_not_configured" }), {
      status: 503, headers
    });
  }

  try {
    const supabase = createClient(supabaseUrl, serviceRoleKey, {
      auth: { persistSession: false, autoRefreshToken: false }
    });
    const { data, error } = await supabase.rpc("next_whatsapp_number");
    if (error) {
      console.error("Counter RPC failed:", error.message);
      return new Response(JSON.stringify({ error: "routing_failed" }), {
        status: 503, headers
      });
    }

    const sequence = Number(data);
    if (!Number.isSafeInteger(sequence) || sequence < 1) {
      console.error("Counter RPC returned an invalid sequence.");
      return new Response(JSON.stringify({ error: "invalid_sequence" }), {
        status: 503, headers
      });
    }

    const number = sequence % 2 === 1 ? "966541503558" : "966541768572";
    return new Response(JSON.stringify({ number, sequence }), {
      status: 200, headers
    });
  } catch (error) {
    console.error("WhatsApp routing exception:", error);
    return new Response(JSON.stringify({ error: "routing_unavailable" }), {
      status: 503, headers
    });
  }
});