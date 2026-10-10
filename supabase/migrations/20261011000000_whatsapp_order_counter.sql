-- Shared, atomic round-robin counter for Eagle Store WhatsApp orders.
create table if not exists public.whatsapp_order_counter (
  id smallint primary key check (id = 1),
  counter bigint not null default 0 check (counter >= 0)
);

insert into public.whatsapp_order_counter (id, counter)
values (1, 0)
on conflict (id) do nothing;

alter table public.whatsapp_order_counter enable row level security;
revoke all on table public.whatsapp_order_counter from public, anon, authenticated;

create or replace function public.next_whatsapp_number()
returns bigint
language plpgsql
security definer
set search_path = public
as $$
declare
  next_value bigint;
begin
  insert into public.whatsapp_order_counter (id, counter)
  values (1, 1)
  on conflict (id)
  do update set counter = public.whatsapp_order_counter.counter + 1
  returning counter into next_value;

  return next_value;
end;
$$;

revoke all on function public.next_whatsapp_number() from public, anon, authenticated;
grant execute on function public.next_whatsapp_number() to service_role;
