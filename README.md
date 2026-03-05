## Scaffolding Sale App Backend Setup

This project now supports a **Supabase no-code backend** for app data while keeping the existing OTP auth flow unchanged.

### What is now backend-enabled
All modules that store data using `SharedPreferences` are now synced through Supabase at app level, including:
- User profile and registration details
- Party/profile data and party management
- Sales / rent / service / stock / union related stored data
- Staff, transporter, purchase, and other locally persisted module records

> In short: this is no longer limited to only staff/transporter/purchase. It is global sync for SharedPreferences-based modules.

### 1) Create a Supabase project
- Create a project at https://supabase.com.
- Open SQL Editor and run `supabase_setup.sql` from this repo.

### 2) Run app with Supabase keys
Use dart-defines:

```bash
flutter run \
  --dart-define=SUPABASE_URL=YOUR_SUPABASE_URL \
  --dart-define=SUPABASE_ANON_KEY=YOUR_SUPABASE_ANON_KEY
```

### 3) Sync behavior
- On startup: cloud data is pulled to local storage.
- While app runs: local data is pushed periodically.
- On resume: cloud refreshes local.
- On pause/background: local snapshot is pushed to cloud.

### 4) Fallback mode
If Supabase keys are not provided, app continues to work in local-only mode.
