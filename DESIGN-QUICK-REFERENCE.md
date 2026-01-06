# Design Quick Reference

Quick lookup guide for common design patterns in Remixer.

## Buttons

### Primary Button (Blue)
```html
class="bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors"
```

### Secondary Button (Gray - Cancel)
```html
class="bg-gray-100 text-gray-700 px-3 py-1.5 rounded-md font-medium text-xs hover:bg-gray-200 transition-colors"
```

### Status Action Buttons
- **Copy**: `bg-blue-200 text-blue-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-blue-300`
- **Mark Posted**: `bg-green-200 text-green-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-green-300`
- **Discard**: `bg-red-200 text-red-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-red-300`
- **Restore**: `bg-yellow-200 text-yellow-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-yellow-300`

## Input Fields
```html
class="w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm"
```

## Cards
```html
class="bg-white rounded-3xl shadow-xl p-6 border-4 border-blue-300"
```

## Navigation Links
```html
class="text-gray-800 hover:text-blue-600 px-2.5 py-1 rounded-md text-xs font-medium transition-colors hover:bg-blue-100"
```

## Status Badges
```html
<!-- Unused/Pending -->
<span class="px-2 py-0.5 bg-yellow-200 text-yellow-900 rounded-full text-xs font-medium">Unused</span>

<!-- Posted -->
<span class="px-2 py-0.5 bg-green-200 text-green-900 rounded-full text-xs font-medium">Posted</span>

<!-- Discarded -->
<span class="px-2 py-0.5 bg-gray-200 text-gray-900 rounded-full text-xs font-medium">Discarded</span>
```

## Tabs
```html
<!-- Active Tab -->
<button class="px-3 py-1.5 border-b-2 border-blue-500 text-blue-600 font-medium text-xs">Tab Name</button>

<!-- Inactive Tab -->
<button class="px-3 py-1.5 border-b-2 border-transparent text-gray-700 hover:text-blue-600 hover:border-blue-300 font-medium text-xs">Tab Name</button>
```

## Headings

### Page Title
```html
<h1 class="text-4xl font-extrabold text-blue-600">Page Title</h1>
```

### Section Heading
```html
<h2 class="text-3xl font-extrabold text-blue-600">Section Title</h2>
```

### Card Title
```html
<h2 class="text-xl font-bold text-gray-800">Card Title</h2>
```

## Color Cheat Sheet

| Purpose | Background | Text | Border |
|---------|-----------|------|--------|
| Primary Action | `bg-blue-600` | `text-white` | - |
| Primary Hover | `bg-blue-700` | `text-white` | - |
| Secondary Action | `bg-gray-100` | `text-gray-700` | - |
| Card Border | - | - | `border-4 border-blue-300` |
| Input Border | - | - | `border-2 border-blue-300` |
| Success | `bg-green-200` | `text-green-900` | - |
| Warning | `bg-yellow-200` | `text-yellow-900` | - |
| Danger | `bg-red-200` | `text-red-900` | - |
| Neutral | `bg-gray-200` | `text-gray-900` | - |

## Spacing Cheat Sheet

| Element | Padding X | Padding Y | Font Size |
|---------|-----------|-----------|-----------|
| Small Button | `px-2.5` | `py-1` | `text-xs` |
| Medium Button | `px-3` | `py-1.5` | `text-xs` |
| Input Field | `px-3` | `py-2` | `text-sm` |
| Navigation Link | `px-2.5` | `py-1` | `text-xs` |
| Status Badge | `px-2` | `py-0.5` | `text-xs` |

## Common Patterns

### Form Container
```html
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl shadow-xl p-8 border-4 border-blue-300">
        <!-- Form content -->
    </div>
</div>
```

### Page Container
```html
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page content -->
</div>
```

### Alert Message
```html
<!-- Success -->
<div class="bg-blue-100 border-4 border-blue-500 text-blue-800 px-6 py-4 rounded-2xl shadow-lg font-semibold">
    Success message
</div>

<!-- Error -->
<div class="bg-red-100 border-4 border-red-500 text-red-800 px-6 py-4 rounded-2xl shadow-lg font-semibold">
    Error message
</div>
```

## Remixer Title (Gradient - Use Only Once)
```html
<a class="text-3xl font-extrabold bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 bg-clip-text text-transparent hover:scale-105 transition-transform">
    Remixer
</a>
```

