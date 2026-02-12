# Welcome Animation Guide

## 🎬 Index.php Welcome Animations

The landing page now features a complete suite of entrance animations that create a welcoming, energetic experience.

### Animation Sequence (Timeline)

```
0.0s  → Header slides down
0.1s  → Brand fades in from left
0.2s  → Title glows and scales up
0.3s  → Subtext slides in
       
0.2s  → Hero section floats up with scale
0.3s  → Hero decoration pulses
0.4s  → Main content slides from left
0.5s  → Buttons cascade in (staggered)
       
0.6-0.8s → Register buttons pop in (each 50ms apart)
          1. Login
          2. Client Register
          3. Driver Register
          4. Coordinator Register
          5. Admin Register
          
0.8s  → Illustration fades in from right
        
1.0s  → Cards glide up with stagger
        - Quick Actions card
        - Active Fleet card
        - Quick Quote card
        
1.0s  → Footer fades in gently
```

### Animation Types Used

#### 1. **Slide Down** (Header)
- Smooth descent from top
- Duration: 0.8s
- Easing: cubic-bezier(0.34, 1.56, 0.64, 1) - bouncy

#### 2. **Glow Effect** (Title)
- Text scales from 0.9 to 1.0
- Text shadow grows from 0 to 30px blur
- Creates "pop-in" effect
- Duration: 0.8s

#### 3. **Float Up** (Hero Section)
- Slides up 40px while scaling from 0.95 to 1.0
- Background gradient breathing effect
- Duration: 0.9s

#### 4. **Pop In** (Register Buttons)
- Scale from 0.6 to 1.0
- Each button staggered 50ms
- Origin point: center (bouncy effect)
- Duration: 0.6s

#### 5. **Cascade Fade** (Content)
- Content slides from left (-30px to 0)
- Opacity 0 to 1
- Each element has unique delay
- Duration: 0.8s

#### 6. **Card Glide** (Sections)
- Slides up 30px with fade
- Staggered by 100ms
- Duration: 0.7s

#### 7. **Pulse Animation** (Decoration)
- Continuous subtle scale (1.0 to 1.05)
- Opacity breathing effect
- Duration: 4s (infinite loop)

### Visual Breakdown

**Header Section:**
```
Title → Glow + Scale
    ↓
Subtitle → Slide In
    ↓
Tagline → Fade
```

**Hero Section:**
```
Background → Float Up + Breathing Pulse
    ↓
Main Content → Slide From Left
    ↓
Register Buttons → Cascade Pop In (5 buttons)
    ↓
Illustration → Fade From Right
```

**Content Cards:**
```
Quick Actions Card → Glide Up
    ↓
Active Fleet Card → Glide Up (delayed)
    ↓
Quote Calculator Card → Glide Up (delayed)
    ↓
Footer → Fade In
```

### Key Features

✨ **Staggered Animations** - Each element enters in sequence for visual flow  
✨ **Bouncy Easing** - cubic-bezier(0.34, 1.56, 0.64, 1) creates playful feel  
✨ **Responsive** - Animations adjust for mobile screens  
✨ **Performance** - Uses CSS transforms and opacity for smooth 60fps  
✨ **Accessible** - Respects `prefers-reduced-motion` setting  
✨ **AOS Integration** - Uses Animate On Scroll library for scroll-based reveals  

### Performance Metrics

- Total initial load animation: ~1.2 seconds
- Smoother on modern browsers (Chrome, Firefox, Safari)
- Uses `transform` and `opacity` (GPU-accelerated)
- No layout thrashing
- Smooth 60fps on most devices

### Customization Options

**Change Colors:**
```css
/* Update in styles.css :root section */
--primary: #0b6efd;  /* Main blue */
--accent: #10b981;   /* Green accent */
```

**Adjust Speed:**
```css
/* Find animation and change duration */
animation: titleGlow 0.8s cubic-bezier(...) /* Change 0.8s to any duration */
```

**Modify Easing:**
```css
/* Bouncy (default) */
cubic-bezier(0.34, 1.56, 0.64, 1)

/* Smooth */
cubic-bezier(0.25, 0.46, 0.45, 0.94)

/* Linear */
linear
```

**Disable for Reduced Motion:**
```css
@media (prefers-reduced-motion: reduce) {
  /* Animations automatically disabled */
}
```

### Browser Support

| Browser | Support | Notes |
|---------|---------|-------|
| Chrome | ✅ Full | Smooth 60fps |
| Firefox | ✅ Full | Smooth 60fps |
| Safari | ✅ Full | Smooth 60fps |
| Edge | ✅ Full | Smooth 60fps |
| IE 11 | ❌ None | No CSS transforms |

### Mobile Considerations

- Animations play on all devices
- Touch interactions unaffected
- Buttons remain fully clickable during animation
- No animation janking on mobile (CSS transforms only)
- Responsive breakpoint at 840px adjusts layout

### Testing Animations

1. **View in browser:** http://localhost/TruckGo/
2. **Open DevTools (F12):** Network → Disable cache
3. **Hard refresh:** Ctrl+Shift+R (clear animations cache)
4. **Slow motion:** DevTools → Performance → Slow down animations
5. **Accessibility:** Settings → Motion → Reduce (disables animations)

### Animation Debug Tips

**Check if animations are running:**
```javascript
// In browser console
const hero = document.querySelector('.welcome-hero');
window.getComputedStyle(hero).animation;
```

**View animation timeline:**
- Open DevTools → Animations tab
- Reload page to see all animations
- Scrub timeline to preview

**Profile animation performance:**
- DevTools → Performance tab
- Record while page loads
- Look for smooth 60fps line

---

## 🎨 Visual Hierarchy

The animations create this visual hierarchy:

1. **Header** (Top priority) - Establishes brand
2. **Hero Content** - Main call-to-action
3. **Buttons** - Action items (cascading)
4. **Content Cards** - Secondary information
5. **Footer** - Acknowledgment

This order guides user attention naturally down the page.

---

**Last Updated:** January 24, 2026  
**Animation Library:** Pure CSS3 + AOS.js  
**Status:** ✅ Production Ready
