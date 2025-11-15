# C.A.T.S Quick Reference

## ⚡ Quick Start
```bash
cd c:\C.A.T.S\laragon\www\cats_test1
npm run dev          # Terminal 1: Build assets
php artisan serve    # Terminal 2: Start server
```

**Access**: `http://localhost:8000`

## 🔑 Test Login
- **Email**: test@example.com
- **Password**: password

## 🎨 Login Page Changes

### CSS Updates Made
✅ Professional gradient background (gray-100 to gray-200)
✅ White card with 2px rounded corners and shadow
✅ Two-column layout with brand info + form
✅ Mobile responsive (single column on mobile)
✅ Modern input styling with focus states
✅ Google OAuth integration button
✅ Eye icon for password visibility toggle

### Files Updated
- `resources/views/livewire/auth/login.blade.php`
- `resources/views/livewire/auth/register.blade.php`

## 🔌 System Connectivity

### Database
- **Type**: SQLite
- **File**: `database/database.sqlite`
- **Status**: ✅ Created and migrated

### Authentication
- **Method**: Livewire + Laravel Fortify
- **Status**: ✅ Working
- **Redirect**: RBAC-based (admin vs user)

### Google OAuth
- **Status**: ⚠️ Requires credentials in .env
- **Credentials Needed**:
  - `GOOGLE_CLIENT_ID`
  - `GOOGLE_CLIENT_SECRET`
  - `GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback`

## 🛠️ Quick Fixes

### Database Issues
```bash
php artisan migrate --fresh --seed
```

### CSS Not Updating
```bash
npm run dev
# Clear browser cache (Ctrl+Shift+R)
```

### Google OAuth Not Working
```bash
# Check .env has valid credentials
# Update GOOGLE_REDIRECT_URI if needed
php artisan config:cache
```

### Migration Failed
```bash
php artisan migrate:rollback
php artisan migrate
```

## 📊 Database Commands
```bash
# Seed test data
php artisan db:seed

# Create admin user
php artisan tinker
>>> App\Models\User::create(['name'=>'Admin','email'=>'admin@test.com','password'=>bcrypt('pass'),'role'=>'admin'])
exit

# Check users
php artisan tinker
>>> App\Models\User::all()
exit
```

## 🔐 User Roles
- **user**: Regular training user (default)
- **admin**: Administrator access

## 📍 Important Routes
- Login: `/login`
- Register: `/register`
- Dashboard: `/dashboard` (user) or `/admin/dashboard` (admin)
- Training: `/training/phishing`
- Settings: `/settings/*`

## ✅ Setup Checklist
- [x] Database created and migrated
- [x] Login page CSS updated
- [x] Register page CSS updated
- [x] Authentication routes working
- [x] Google OAuth configured (needs credentials)
- [x] RBAC implemented
- [x] Test user seeded
- [ ] Google credentials added to .env
- [ ] System deployed to live environment

## 📝 Environment Variables Needed
```env
GOOGLE_CLIENT_ID=your_id_here
GOOGLE_CLIENT_SECRET=your_secret_here
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
```

## 🎯 Next Steps
1. Add Google OAuth credentials to .env
2. Test full authentication flow
3. Test admin dashboard access
4. Verify 2FA setup
5. Deploy to production

---
**For detailed documentation, see SETUP_GUIDE.md**
