# TruckGo Form Styling & Animation Guide

## 🎨 Enhanced Form Features

The CSS has been completely redesigned with beautiful animations and modern styling for all forms across the application.

### Key Features:

✨ **Smooth Entrance Animations** - Forms slide in with a bouncy cubic-bezier easing  
✨ **Staggered Field Animations** - Each input animates in sequence for visual flow  
✨ **Interactive Input States** - Focus, hover, active, and error states with smooth transitions  
✨ **Button Ripple Effects** - Click ripple animation for all buttons  
✨ **Form Validation Feedback** - Error shake animations and color-coded messages  
✨ **Responsive Design** - Adapts beautifully to all screen sizes  

---

## 📋 HTML Structure Examples

### Basic Form Structure

```html
<form>
  <div class="form-section">
    <h3>Personal Information</h3>
    
    <div class="form-group">
      <label for="name" class="required">Full Name</label>
      <input type="text" id="name" placeholder="Enter your name" required>
      <span class="field-error"></span>
    </div>

    <div class="form-group">
      <label for="email" class="required">Email</label>
      <input type="email" id="email" placeholder="Enter your email" required>
      <span class="field-error"></span>
    </div>
  </div>

  <div class="form-section">
    <h3>Company Details</h3>
    
    <div class="form-row">
      <div class="form-group">
        <label for="company">Company Name</label>
        <input type="text" id="company" placeholder="Company name">
        <span class="field-error"></span>
      </div>

      <div class="form-group">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" placeholder="Phone number">
        <span class="field-error"></span>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="button" class="btn ghost" onclick="window.history.back()">Cancel</button>
    <button type="submit" class="btn primary">Submit</button>
  </div>
</form>
```

### Form Groups with Validation

```html
<div class="form-group">
  <label for="password" class="required">Password</label>
  <input type="password" id="password" placeholder="Min 8 characters" required>
  <span class="field-error">Password must be at least 8 characters</span>
</div>
```

### Two-Column Layout

```html
<div class="form-row">
  <div class="form-group">
    <label for="pickup">Pickup Location</label>
    <input type="text" id="pickup" placeholder="Where from?">
  </div>

  <div class="form-group">
    <label for="delivery">Delivery Location</label>
    <input type="text" id="delivery" placeholder="Where to?">
  </div>
</div>
```

### Select Dropdown

```html
<div class="form-group">
  <label for="truck-type">Truck Type</label>
  <select id="truck-type" required>
    <option value="">Select truck type...</option>
    <option value="box">Box Truck</option>
    <option value="flatbed">Flatbed</option>
    <option value="pickup">Pickup Truck</option>
  </select>
  <span class="field-error"></span>
</div>
```

### Textarea

```html
<div class="form-group">
  <label for="description">Description</label>
  <textarea id="description" placeholder="Describe the shipment..."></textarea>
  <span class="field-error"></span>
</div>
```

### Checkbox & Radio

```html
<div class="form-group">
  <label>
    <input type="checkbox" name="fragile"> Item is fragile
  </label>
</div>

<div class="form-group">
  <label>
    <input type="radio" name="urgency" value="normal"> Normal
  </label>
  <label>
    <input type="radio" name="urgency" value="urgent"> Urgent
  </label>
</div>
```

---

## 🎯 CSS Classes for Styling

### Input States

```css
/* Error State */
input.error { border-color: #ef4444; }

/* Success State */
input.success { border-color: var(--accent); }

/* Disabled State */
input:disabled { opacity: 0.5; }
```

### Button Variations

```html
<!-- Primary Button -->
<button class="btn primary">Submit</button>

<!-- Ghost Button -->
<button class="btn ghost">Cancel</button>

<!-- Loading Button -->
<button class="btn primary loading">Processing...</button>

<!-- Disabled Button -->
<button class="btn primary" disabled>Disabled</button>

<!-- Button Group -->
<div class="btn-group">
  <button class="btn ghost">Back</button>
  <button class="btn primary">Continue</button>
</div>

<!-- Stacked Button Group -->
<div class="btn-group stacked">
  <button class="btn primary">Save</button>
  <button class="btn ghost">Discard</button>
</div>
```

### Validation Messages

```html
<div class="validation-message success">
  ✓ Email verified successfully
</div>

<div class="validation-message error">
  ✗ Password is too weak
</div>

<div class="validation-message info">
  ℹ This field is required
</div>
```

---

## 🎬 Animation Breakdown

### 1. Form Entrance
```css
@keyframes formSlideIn
- Duration: 0.5s
- Effect: Slides up from 20px below with bounce
```

### 2. Field Stagger
```css
- Each field enters with 50ms delay
- Creates cascading animation effect
- Makes 5-6 fields animate smoothly
```

### 3. Button Ripple
```css
- Click anywhere on button
- Ripple expands outward from click point
- Duration: 0.6s
```

### 4. Input Focus
```css
- Border animates to primary color
- Box-shadow grows
- Field lifts 2px up
- All in 0.3s
```

### 5. Error Shake
```css
@keyframes errorShake
- Shakes left/right 6px
- 4 frames over 0.4s
- Immediately catches attention
```

---

## 🎨 Color States

| State | Color | Usage |
|-------|-------|-------|
| Default | `#e6e9ee` (light gray) | Inactive input |
| Focus | `var(--primary)` (blue) | Active input |
| Error | `#ef4444` (red) | Validation failed |
| Success | `var(--accent)` (green) | Valid input |
| Hover | `#d4d9e3` (medium gray) | Mouse over |

---

## 📱 Responsive Breakpoints

| Screen Size | Changes |
|------------|---------|
| Desktop | Two-column form-row |
| Tablet (840px) | Single column layout |
| Mobile (640px) | Full-width buttons stack vertically |

---

## ⚡ Performance Tips

1. **Use the `.form-group` class** for consistent spacing
2. **Wrap related fields** in `.form-section` with h3 headers
3. **Use `.form-row`** for side-by-side inputs
4. **Always include `.field-error` span** even if empty
5. **Add `class="required"` to label** for asterisk indicator

---

## 🔧 Customization

### Change Primary Color
Edit in `styles.css`:
```css
:root {
  --primary: #0b6efd;  /* Change this */
  --accent: #10b981;
}
```

### Adjust Animation Speed
Find animation definitions and change duration:
```css
@keyframes formSlideIn {
  animation-duration: 0.5s; /* Change to 0.3s or 1s */
}
```

### Disable Animations (Accessibility)
Users with `prefers-reduced-motion` setting will have animations disabled automatically via:
```css
@media (prefers-reduced-motion: reduce) {
  /* animations disabled */
}
```

---

## ✅ Best Practices

1. ✅ Always include labels for accessibility
2. ✅ Use `required` attribute on required fields
3. ✅ Provide placeholder text as hints
4. ✅ Use `.field-error` for validation messages
5. ✅ Group related fields in `.form-section`
6. ✅ Use `.form-actions` for buttons
7. ✅ Test on mobile devices
8. ✅ Provide keyboard navigation (built-in)

---

## 🐛 Troubleshooting

**Animations not playing?**
- Check if user has `prefers-reduced-motion` enabled
- Verify CSS file is loaded (F12 → Network)
- Clear browser cache

**Buttons not responding?**
- Check for `disabled` attribute
- Verify event listeners are attached
- Check browser console for errors

**Form not validating?**
- Ensure `.field-error` spans are present
- Check that class names match exactly
- Verify JavaScript is attaching error classes

---

## 📚 Examples in Project

View these files to see form styling in action:

- `client-register.php` - Client registration form
- `request-shipment.php` - Complex multi-field form with calculations
- `client-profile.php` - Edit form with section grouping
- `login.php` - Simple login form

---

**Last Updated:** January 24, 2026  
**Version:** 1.0.0
