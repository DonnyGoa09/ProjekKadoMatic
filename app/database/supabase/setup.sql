-- Run this once in the Supabase SQL Editor before Laravel migrations.
-- Keep this schema private; Laravel connects with its server-side database URL.
create schema if not exists kadomatic;
revoke all on schema kadomatic from public;
revoke all on schema kadomatic from anon, authenticated;
