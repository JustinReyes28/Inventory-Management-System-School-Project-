# AGENTS.md - Unified AI Context

## Project Overview

This is a web application built with PHP, HTML, CSS, JavaScript, and tailwind.

## Tech Stack

- **Backend**: PHP
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **UI Framework**: tailwind 5
- **Server**: XAMPP (Apache + MySQL)

## Code Conventions

### PHP

- Use snake_case for variables and functions
- Use descriptive variable names
- Always sanitize user input
- Use prepared statements for database queries
- Keep business logic separate from presentation

### JavaScript

- Use camelCase for variables and functions
- Use `const` and `let`, avoid `var`
- Use template literals for string interpolation
- Handle errors gracefully with try/catch

### CSS/HTML

- Use BEM naming convention for CSS classes
- Ensure responsive design with tailwind grid
- Maintain semantic HTML structure
- Keep accessibility in mind (ARIA labels, alt text)

## File Organization

- `/src/components/` - Reusable UI components
- `/src/assets/` - Static assets (images, fonts)
- `/src/css/` - Custom stylesheets
- `/src/js/` - Custom JavaScript files

## Important Rules

1. Never commit sensitive data (API keys, passwords)
2. Always validate and sanitize form inputs
3. Use CSRF tokens for form submissions
4. Follow PSR-12 coding standards for PHP
5. Test changes before committing

## AI Assistant Guidelines

- Always read existing code before making changes
- Maintain consistency with existing code style
- Ask for clarification if requirements are unclear
- Explain significant changes briefly
- Focus on one task at a time
