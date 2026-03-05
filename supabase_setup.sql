-- Run this SQL in your Supabase SQL editor.
create table if not exists public.app_data (
  phone text not null,
  data_key text not null,
  data_value text not null,
  updated_at timestamptz not null default now(),
  primary key (phone, data_key)
);

alter table public.app_data enable row level security;

create policy "allow anon full access for app_data"
on public.app_data
for all
using (true)
with check (true);
