# Remixer Design System

This document outlines the design system, color palette, typography, spacing, and component styles used throughout the Remixer application.

## Design Philosophy

Remixer follows a **minimalistic design approach** with:
- Clean, uncluttered interfaces
- Small, compact UI elements
- Blue as the primary brand color
- Playful gradient accent for the "Remixer" title only
- Mobile-first responsive design
- Consistent spacing and sizing throughout

## Color Palette

### Primary Colors (Blue)
The application uses blue as the primary brand color:

- **Background**: `bg-blue-50` - Light blue background for the entire application
- **Primary Actions**: `bg-blue-600` - Main action buttons (hover: `bg-blue-700`)
- **Borders**: `border-blue-300` - Card and input borders
- **Accents**: `border-blue-500` - Navigation border and active states
- **Hover States**: `hover:bg-blue-100` - Subtle hover backgrounds
- **Text Links**: `text-blue-600` - Links and interactive text (hover: `text-blue-700`)
- **Light Variants**: `bg-blue-100`, `bg-blue-200` - Light backgrounds for secondary elements

### Status Colors
Used for tweet status indicators and action buttons:

- **Pending/Unused**: `bg-yellow-200` with `text-yellow-900` - Yellow for unused tweets
- **Posted**: `bg-green-200` with `text-green-900` - Green for posted tweets
- **Discarded**: `bg-gray-200` with `text-gray-900` - Gray for discarded tweets
- **Discard Action**: `bg-red-200` with `text-red-900` - Red for discard button
- **Restore Action**: `bg-yellow-200` with `text-yellow-900` - Yellow for restore button

### Neutral Colors
- **Text Primary**: `text-gray-800` - Main text color
- **Text Secondary**: `text-gray-600` - Secondary text (character counts, metadata)
- **Text Muted**: `text-gray-500` - Muted text
- **Borders**: `border-gray-200`, `border-gray-300` - Neutral borders
- **Backgrounds**: `bg-white` - Card backgrounds
- **Cancel/Secondary Actions**: `bg-gray-100` with `text-gray-700` - Cancel buttons

### Special Elements
- **Remixer Title Gradient**: `bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500` - Only used for the main "Remixer" title in navigation
- **Error Messages**: `bg-red-100` with `border-red-500` and `text-red-800`
- **Success Messages**: `bg-blue-100` with `border-blue-500` and `text-blue-800`

## Typography

### Font Family
- **Primary Font**: Poppins (imported from Google Fonts)
- **Weights Used**: 400 (regular), 500 (medium), 600 (semibold), 700 (bold), 800 (extrabold)
- **Fallback**: `ui-sans-serif, system-ui, sans-serif`

### Font Sizes
- **Extra Small**: `text-xs` (0.75rem) - Buttons, badges, metadata
- **Small**: `text-sm` (0.875rem) - Input fields, secondary text
- **Base**: `text-base` (1rem) - Default body text
- **Large**: `text-lg` (1.125rem) - Section descriptions
- **Extra Large**: `text-xl` (1.25rem) - Card titles
- **2XL**: `text-2xl` (1.5rem) - Section headings
- **3XL**: `text-3xl` (1.875rem) - Page headings
- **4XL**: `text-4xl` (2.25rem) - Main page titles

### Font Weights
- **Regular**: `font-normal` (400) - Body text
- **Medium**: `font-medium` (500) - Buttons, labels
- **Semibold**: `font-semibold` (600) - Emphasis
- **Bold**: `font-bold` (700) - Strong emphasis
- **Extrabold**: `font-extrabold` (800) - Headings, titles

## Spacing & Sizing

### Button Sizes
All buttons follow a minimalistic, compact design:

- **Small Buttons**: `px-2.5 py-1` - Navigation links, small actions
- **Medium Buttons**: `px-3 py-1.5` - Primary action buttons
- **Full Width Buttons**: `w-full py-1.5` - Form submit buttons

### Input Sizes
- **Padding**: `px-3 py-2` - All input fields and textareas
- **Border Width**: `border-2` - Thin borders for minimalistic look
- **Border Radius**: `rounded-lg` - Consistent rounded corners

### Card Sizes
- **Padding**: `p-6` or `p-8` - Card content padding
- **Border Radius**: `rounded-3xl` - Large rounded corners for cards
- **Border Width**: `border-4` - Thick borders for cards
- **Shadow**: `shadow-xl` - Prominent shadows for depth

### Container Sizes
- **Max Width**: `max-w-7xl` - Main content containers
- **Max Width (Forms)**: `max-w-4xl` - Form containers
- **Max Width (Auth)**: `max-w-md` - Authentication forms

## Component Styles

### Buttons

#### Primary Button
```html
<button class="bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
    Button Text
</button>
```

#### Secondary Button (Cancel)
```html
<button class="bg-gray-100 text-gray-700 px-3 py-1.5 rounded-md font-medium text-xs hover:bg-gray-200 transition-colors">
    Cancel
</button>
```

#### Status Action Buttons
- **Copy**: `bg-blue-200 text-blue-900` (hover: `bg-blue-300`)
- **Mark Posted**: `bg-green-200 text-green-900` (hover: `bg-green-300`)
- **Discard**: `bg-red-200 text-red-900` (hover: `bg-red-300`)
- **Restore**: `bg-yellow-200 text-yellow-900` (hover: `bg-yellow-300`)

### Input Fields
```html
<input class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
```

### Cards
```html
<div class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300">
    <!-- Card content -->
</div>
```

### Navigation
- **Height**: `h-20` - Navigation bar height
- **Background**: `bg-white` with `shadow-xl`
- **Border**: `border-b-4 border-blue-500`
- **Links**: `px-2.5 py-1 rounded-md text-xs font-medium`

### Tabs
- **Padding**: `px-3 py-1.5`
- **Active State**: `border-b-2 border-blue-500 text-blue-600`
- **Inactive State**: `border-transparent text-gray-700`
- **Hover**: `hover:text-blue-600 hover:border-blue-300`

### Status Badges
- **Size**: `px-2 py-0.5`
- **Shape**: `rounded-full`
- **Text**: `text-xs font-medium`
- Colors match status colors (yellow, green, gray)

## Layout Structure

### Page Structure
```
<body class="bg-blue-50 min-h-screen font-sans">
    <nav>...</nav>
    <main class="py-8">
        <!-- Content -->
    </main>
</body>
```

### Grid Layouts
- **Posts Grid**: `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6`
- **Statistics Grid**: `grid grid-cols-1 md:grid-cols-3 gap-4`

### Responsive Breakpoints
- **Mobile**: Default (no prefix)
- **Tablet**: `md:` (768px+)
- **Desktop**: `lg:` (1024px+)

## Transitions & Animations

### Transitions
- **Colors**: `transition-colors` - Smooth color transitions on hover
- **All Properties**: `transition-all` - General transitions
- **Transform**: `transition-transform` - For scale effects (Remixer title)

### Hover Effects
- **Buttons**: Darker background color on hover
- **Links**: Color change and background highlight
- **Cards**: Border color change (`hover:border-blue-300`)

## Special Elements

### Remixer Title
The only element using a gradient:
```html
<a class="text-3xl font-extrabold bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 bg-clip-text text-transparent hover:scale-105 transition-transform">
    Remixer
</a>
```

### Alert Messages
- **Success**: `bg-blue-100 border-4 border-blue-500 text-blue-800`
- **Error**: `bg-red-100 border-4 border-red-500 text-red-800`
- **Padding**: `px-6 py-4`
- **Border Radius**: `rounded-2xl`

## Design Tokens (CSS Variables)

The following CSS variables are defined in `resources/css/app.css` for consistency:

```css
--color-primary: #2563eb;        /* blue-600 */
--color-primary-hover: #1d4ed8;  /* blue-700 */
--color-primary-light: #dbeafe;  /* blue-100 */
--color-primary-border: #93c5fd; /* blue-300 */
--color-background: #eff6ff;     /* blue-50 */

--color-success: #10b981;         /* green-600 */
--color-success-light: #d1fae5;  /* green-200 */
--color-warning: #f59e0b;         /* yellow-600 */
--color-warning-light: #fef3c7;  /* yellow-200 */
--color-danger: #ef4444;          /* red-600 */
--color-danger-light: #fee2e2;   /* red-200 */

--font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
--font-size-xs: 0.75rem;
--font-size-sm: 0.875rem;
--font-size-base: 1rem;

--spacing-button-sm: 0.625rem 0.25rem;  /* px-2.5 py-1 */
--spacing-button-md: 0.75rem 0.375rem;  /* px-3 py-1.5 */
--spacing-input: 0.75rem 0.5rem;        /* px-3 py-2 */

--border-radius-sm: 0.375rem;    /* rounded-md */
--border-radius-md: 0.5rem;      /* rounded-lg */
--border-radius-lg: 1.5rem;      /* rounded-3xl */

--border-width-thin: 2px;
--border-width-thick: 4px;
```

## Best Practices

1. **Consistency**: Always use the defined color palette and spacing values
2. **Minimalism**: Keep buttons and UI elements small and compact
3. **Accessibility**: Ensure sufficient color contrast (blue-600 on white meets WCAG AA)
4. **Responsive**: Always design mobile-first, then enhance for larger screens
5. **Gradients**: Only use gradients for the "Remixer" title - nowhere else
6. **Status Colors**: Use semantic colors (green=success, red=danger, yellow=warning, gray=neutral)
7. **Transitions**: Add smooth transitions for interactive elements
8. **Typography**: Use Poppins font family consistently throughout

## Component Examples

### Complete Button Example
```html
<!-- Primary Action -->
<button class="bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
    Save Post
</button>

<!-- Secondary Action -->
<a href="#" class="bg-gray-100 text-gray-700 px-3 py-1.5 rounded-md font-medium text-xs hover:bg-gray-200 transition-colors">
    Cancel
</a>
```

### Complete Card Example
```html
<div class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300 hover:border-blue-400 transition-all">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Card Title</h2>
    <p class="text-gray-600 text-sm">Card content goes here.</p>
</div>
```

### Complete Form Input Example
```html
<div>
    <label for="email" class="block text-sm font-semibold text-gray-800 mb-2">Email</label>
    <input 
        id="email" 
        type="email" 
        class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm"
    >
</div>
```

## Future Considerations

When extending the design system:
1. Add new colors to the CSS variables section
2. Document new component patterns in this file
3. Maintain consistency with existing minimalistic approach
4. Test on mobile devices to ensure touch targets are adequate
5. Consider dark mode support (if needed in future)

