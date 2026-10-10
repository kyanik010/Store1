const corsHeaders = {
  "Access-Control-Allow-Origin": "*",
  "Access-Control-Allow-Methods": "POST, OPTIONS",
  "Access-Control-Allow-Headers": "Content-Type",
  "Content-Type": "application/json; charset=utf-8",
  "Cache-Control": "no-store"
};

export default async (request) => {
  if (request.method === "OPTIONS") {
    return new Response(null, { status: 204, headers: corsHeaders });
  }
  if (request.method !== "POST") {
    return new Response(JSON.stringify({ error: "method_not_allowed" }), {
      status: 405, headers: corsHeaders
    });
  }

  const supabaseUrl = process.env.SUPABASE_URL;
  const serviceKey = process.env.SUPABASE_SERVICE_ROLE_KEY;
  if (!supabaseUrl || !serviceKey) {
    console.error("Missing Supabase environment configuration for WhatsApp routing.");
    return new Response(JSON.stringify({ error: "routing_not_configured" }), {
      status: 503, headers: corsHeaders
    });
  }

  try {
    const rpcResponse = await fetch(
      supabaseUrl.replace(/\/$/, "") + "/rest/v1/rpc/next_whatsapp_number",
      {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "apikey": serviceKey,
          "Authorization": "Bearer " + serviceKey
        },
        body: "{}"
      }
    );
    if (!rpcResponse.ok) {
      console.error("WhatsApp routing RPC failed with status", rpcResponse.status);
      return new Response(JSON.stringify({ error: "routing_failed" }), {
        status: 503, headers: corsHeaders
      });
    }

    const sequence = Number(await rpcResponse.json());
    if (!Number.isSafeInteger(sequence) || sequence < 1) {
      console.error("WhatsApp routing RPC returned an invalid sequence.");
      return new Response(JSON.stringify({ error: "invalid_sequence" }), {
        status: 503, headers: corsHeaders
      });
    }

    const number = sequence % 2 === 1 ? "966541503558" : "966541768572";
    return new Response(JSON.stringify({ number }), {
      status: 200, headers: corsHeaders
    });
  } catch (error) {
    console.error("WhatsApp routing request failed:", error);
    return new Response(JSON.stringify({ error: "routing_unavailable" }), {
      status: 503, headers: corsHeaders
    });
  }
};
