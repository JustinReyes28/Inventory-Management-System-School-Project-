# AGENTS.md - Component-Specific Instructions

## Component Development Guidelines

This file provides specific instructions for AI assistants working on components in this directory.

## Component Structure

Each component should follow this structure:
```
components/
├── component-name/
│   ├── index.php          # Main component file
│   ├── style.css          # Component styles
│   └── script.js          # Component JavaScript (if needed)
```

## Naming Conventions

### Files
- Use kebab-case for folder names: `user-card/`, `nav-bar/`
- Use lowercase for files: `index.php`, `style.css`

### CSS Classes
- Use BEM naming: `.block__element--modifier`
- Prefix with component name: `.user-card__title`

### JavaScript
- Use camelCase for functions and variables
- Prefix with component name if global: `userCard.init()`

## Component Template

```php
<?php
/**
 * Component Name
 * Description of what this component does
 */
?>

<div class="component-name">
    <!-- Component content -->
</div>

<style>
.component-name {
    /* Component styles */
}
</style>

<script>
// Component JavaScript (if needed)
document.addEventListener('DOMContentLoaded', function() {
    // Component logic
});
</script>
```

## Best Practices

1. **Keep components self-contained**
   - All styles should be scoped to the component
   - JavaScript should be modular
   - Avoid dependencies on other components

2. **Use semantic HTML**
   - Use appropriate HTML5 elements
   - Include ARIA labels for accessibility
   - Maintain logical heading structure

3. **Responsive Design**
   - Mobile-first approach
   - Use Bootstrap grid system
   - Test on multiple screen sizes

4. **Performance**
   - Minimize DOM queries
   - Use event delegation
   - Lazy load images

5. **Security**
   - Escape output: `<?= htmlspecialchars($variable) ?>`
   - Validate inputs before processing
   - Use CSRF tokens for forms

## Common Patterns

### Form Component
```php
<form method="POST" action="" class="component-form">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    
    <div class="form-group">
        <label for="field">Label</label>
        <input type="text" id="field" name="field" class="form-control" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
```

### Card Component
```php
<div class="card component-card">
    <div class="card-header">
        <h3 class="card-title"><?= htmlspecialchars($title) ?></h3>
    </div>
    <div class="card-body">
        <?= htmlspecialchars($content) ?>
    </div>
    <div class="card-footer">
        <button class="btn btn-sm btn-outline-primary">Action</button>
    </div>
</div>
```

## Testing Checklist

Before completing a component, verify:

- [ ] Works in Chrome, Firefox, Safari
- [ ] Responsive on mobile, tablet, desktop
- [ ] No console errors
- [ ] All user inputs are validated
- [ ] XSS prevention implemented
- [ ] Accessible (keyboard navigation, screen readers)
- [ ] Performance optimized
- [ ] Documentation added

## Questions?

If you're unsure about component implementation:
1. Check existing components for patterns
2. Refer to main AGENTS.md for general guidelines
3. Consult Bootstrap 5 documentation
4. Ask for clarification when needed
