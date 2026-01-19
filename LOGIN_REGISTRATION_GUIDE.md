# User & Instructor Login & Registration Guide

## 📋 Step-by-Step Setup

### 1. WordPress Admin e Pages Create Korun

#### User Login Page:
1. WordPress Admin → **Pages** → **Add New**
2. **Title**: `Login`
3. **Slug**: `login` (auto hobe)
4. **Page Attributes** → **Template**: `Login Page` select korun
5. **Publish**

#### User Register Page:
1. **Pages** → **Add New**
2. **Title**: `Register`
3. **Slug**: `register`
4. **Template**: `Register Page`
5. **Publish**

#### User Dashboard Page:
1. **Pages** → **Add New**
2. **Title**: `Dashboard`
3. **Slug**: `dashboard`
4. **Template**: `Dashboard Page`
5. **Publish**

#### Instructor Login Page:
1. **Pages** → **Add New**
2. **Title**: `Instructor Login`
3. **Slug**: `instructor-login`
4. **Template**: `Instructor Login Page`
5. **Publish**

#### Instructor Register Page:
1. **Pages** → **Add New**
2. **Title**: `Instructor Register`
3. **Slug**: `instructor-register`
4. **Template**: `Instructor Register Page`
5. **Publish**

#### Instructor Dashboard Page:
1. **Pages** → **Add New**
2. **Title**: `Instructor Dashboard`
3. **Slug**: `instructor-dashboard`
4. **Template**: `Instructor Dashboard Page`
5. **Publish**

---

### 2. WordPress Settings Configure Korun

#### User Registration Enable:
1. WordPress Admin → **Settings** → **General**
2. **"Anyone can register"** checkbox tick korun ✅
3. **Default Role**: `Subscriber` select korun
4. **Save Changes**

#### Permalinks Setup:
1. **Settings** → **Permalinks**
2. **"Post name"** select korun (recommended)
3. **Save Changes** (rewrite rules flush korar jonno)

---

## 🔗 Page URLs

After setup, pages will be accessible at:

### User Pages:
- **Login**: `http://yoursite.com/login/`
- **Register**: `http://yoursite.com/register/`
- **Dashboard**: `http://yoursite.com/dashboard/`

### Instructor Pages:
- **Instructor Login**: `http://yoursite.com/instructor-login/`
- **Instructor Register**: `http://yoursite.com/instructor-register/`
- **Instructor Dashboard**: `http://yoursite.com/instructor-dashboard/`

---

## 📝 How It Works

### User Registration Process:

1. **User visits** `/register/`
2. **Fills form**:
   - First Name
   - Last Name
   - Username
   - Email
   - Password
3. **Submits form** → Account created
4. **Auto-login** → Redirected to `/dashboard/`
5. **Dashboard shows**:
   - Welcome message
   - Stats (Streak, Practice Time, Classes Completed)
   - Enrolled Courses
   - Progress tracking

### User Login Process:

1. **User visits** `/login/`
2. **Enters credentials**:
   - Username/Email
   - Password
   - Remember Me (optional)
3. **Submits** → Logged in
4. **Redirected to** `/dashboard/`

### Instructor Registration Process:

1. **Instructor visits** `/instructor-register/`
2. **Fills form**:
   - First Name
   - Last Name
   - Username
   - Email
   - Password
   - Specialty
   - Years of Experience
   - Bio
3. **Submits** → Account created with `is_instructor` meta
4. **Status**: Pending approval (admin can approve from NLE Dashboard)
5. **After approval** → Can access instructor dashboard

### Instructor Login Process:

1. **Instructor visits** `/instructor-login/`
2. **Enters credentials**
3. **System checks** if user has `is_instructor` meta
4. **If approved** → Redirected to `/instructor-dashboard/`
5. **If not approved** → Shows pending message

---

## 🎯 Features

### User Dashboard Features:
- ✅ Welcome message with first name
- ✅ Current Streak counter
- ✅ Total Practice Time
- ✅ Classes Completed
- ✅ Best Streak
- ✅ My Courses section with progress bars
- ✅ Quick actions (Browse Courses)

### Instructor Dashboard Features:
- ✅ Instructor-specific stats
- ✅ Total Students
- ✅ Total Classes
- ✅ Average Rating
- ✅ Total Revenue
- ✅ My Classes section
- ✅ Quick actions

---

## 🔐 Security Features

- ✅ Password validation
- ✅ Email validation
- ✅ Username uniqueness check
- ✅ Sanitization of all inputs
- ✅ Nonce verification for forms
- ✅ Redirect protection
- ✅ Role-based access control

---

## 🛠️ Admin Management

### Approve Instructors:
1. WordPress Admin → **NLE Dashboard** → **Instructors**
2. **Pending Instructors** section e dekhabe
3. **Approve** button click korle instructor approved hobe
4. **Reject** button click korle instructor rejected hobe

### Manage Users:
1. **NLE Dashboard** → **Users**
2. View all users
3. Edit user details
4. View user statistics
5. Delete users (if needed)

---

## 📱 Testing Checklist

### User Registration:
- [ ] Visit `/register/`
- [ ] Fill form with valid data
- [ ] Submit form
- [ ] Check if redirected to dashboard
- [ ] Verify user data saved correctly

### User Login:
- [ ] Visit `/login/`
- [ ] Enter correct credentials
- [ ] Check if logged in successfully
- [ ] Verify redirect to dashboard

### Instructor Registration:
- [ ] Visit `/instructor-register/`
- [ ] Fill all fields including specialty/bio
- [ ] Submit form
- [ ] Check if `is_instructor` meta is set
- [ ] Verify pending status

### Instructor Login:
- [ ] Visit `/instructor-login/`
- [ ] Login with instructor credentials
- [ ] Check redirect to instructor dashboard
- [ ] Verify instructor-specific data shows

---

## ⚠️ Troubleshooting

### Issue: "Template not found"
**Solution**: Make sure page template is selected correctly in Page Attributes

### Issue: "Registration not working"
**Solution**: 
1. Check Settings → General → "Anyone can register" is enabled
2. Check permalinks are saved
3. Clear browser cache

### Issue: "Redirect not working"
**Solution**: 
1. Check page slugs are correct
2. Verify pages are published
3. Flush permalinks (Settings → Permalinks → Save)

### Issue: "Instructor approval not showing"
**Solution**: 
1. Check user meta `is_instructor` is set
2. Verify admin has access to NLE Dashboard
3. Check if instructor registered properly

---

## 📞 Support

Jodi kono problem hoy, check korun:
1. WordPress error logs
2. Browser console for JavaScript errors
3. NLE Dashboard → System Status for system info

---

**All pages are ready! Just create them in WordPress admin and they'll work automatically!** 🎉

