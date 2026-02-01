# Contributing to Growup Agro

First off, thank you for considering contributing to Growup Agro! It's people like you that make this project such a great tool for the agricultural community.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [How Can I Contribute?](#how-can-i-contribute)
- [Development Setup](#development-setup)
- [Coding Standards](#coding-standards)
- [Commit Guidelines](#commit-guidelines)
- [Pull Request Process](#pull-request-process)
- [Bug Reports](#bug-reports)
- [Feature Requests](#feature-requests)
- [Style Guides](#style-guides)

## Code of Conduct

This project and everyone participating in it is governed by our Code of Conduct. By participating, you are expected to uphold this code. Please report unacceptable behavior to [support@growupagro.com](mailto:support@growupagro.com).

### Our Pledge

We pledge to make participation in our project a harassment-free experience for everyone, regardless of age, body size, disability, ethnicity, gender identity and expression, level of experience, nationality, personal appearance, race, religion, or sexual identity and orientation.

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the existing issues as you might find out that you don't need to create one. When you are creating a bug report, please include as many details as possible:

- **Use a clear and descriptive title**
- **Describe the exact steps to reproduce the problem**
- **Provide specific examples to demonstrate the steps**
- **Describe the behavior you observed and what behavior you expected**
- **Include screenshots if possible**
- **Include your environment details** (OS, PHP version, Laravel version, etc.)

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion, please include:

- **Use a clear and descriptive title**
- **Provide a detailed description of the suggested enhancement**
- **Provide specific examples to demonstrate the enhancement**
- **Explain why this enhancement would be useful**

### Pull Requests

- Fill in the required template
- Follow the [coding standards](#coding-standards)
- Include appropriate test cases
- Update documentation as needed
- End all files with a newline

## Development Setup

### Prerequisites

- PHP >= 8.1
- Composer >= 2.x
- Node.js >= 16.x
- MySQL >= 8.0

### Local Development

1. **Fork and Clone**
   ```bash
   git clone https://github.com/your-username/growupagro.git
   cd growupagro
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure Database**
   Update `.env` with your database credentials

5. **Run Migrations**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Create Storage Link**
   ```bash
   php artisan storage:link
   ```

7. **Build Assets**
   ```bash
   npm run dev
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

### Branch Strategy

- `main` - Production-ready code
- `develop` - Development branch
- `feature/*` - New features
- `bugfix/*` - Bug fixes
- `hotfix/*` - Emergency fixes

## Coding Standards

### PHP Code Style

We follow **PSR-12** coding standards. Use Laravel Pint for automatic formatting:

```bash
./vendor/bin/pint
```

### Laravel Best Practices

1. **Follow Laravel Conventions**
   - Use Eloquent over raw SQL queries
   - Use Laravel's built-in validation
   - Follow RESTful routing conventions
   - Use dependency injection

2. **Model Conventions**
   ```php
   // Good
   class InvestmentProject extends Model
   {
       protected $fillable = ['name', 'description'];
       
       public function investors()
       {
           return $this->belongsToMany(Investor::class);
       }
   }
   ```

3. **Controller Conventions**
   ```php
   // Keep controllers thin
   public function store(StoreProjectRequest $request)
   {
       $project = $this->projectService->create($request->validated());
       
       return redirect()->route('projects.show', $project)
           ->with('success', 'Project created successfully');
   }
   ```

4. **Use Form Requests**
   ```php
   php artisan make:request StoreProjectRequest
   ```

5. **Service Classes for Business Logic**
   ```php
   // app/Services/ProjectService.php
   class ProjectService
   {
       public function create(array $data): Project
       {
           // Business logic here
       }
   }
   ```

### Database Guidelines

1. **Migration Naming**
   ```bash
   php artisan make:migration create_projects_table
   php artisan make:migration add_status_to_projects_table
   ```

2. **Use Migrations for Schema Changes**
   - Never modify existing migrations that have been committed
   - Always create new migrations for changes

3. **Foreign Key Conventions**
   ```php
   $table->foreignId('user_id')->constrained()->onDelete('cascade');
   ```

### JavaScript/Frontend

1. **Use Alpine.js for Interactivity**
   ```html
   <div x-data="{ open: false }">
       <button @click="open = !open">Toggle</button>
       <div x-show="open">Content</div>
   </div>
   ```

2. **TailwindCSS Utility Classes**
   - Use utility classes over custom CSS
   - Follow mobile-first approach
   - Use design system colors and spacing

### Testing Standards

1. **Write Tests for New Features**
   ```php
   public function test_user_can_create_investment()
   {
       $user = User::factory()->create();
       
       $response = $this->actingAs($user)
           ->post('/investments', [
               'project_id' => 1,
               'amount' => 1000,
           ]);
       
       $response->assertStatus(201);
       $this->assertDatabaseHas('investments', [
           'user_id' => $user->id,
           'amount' => 1000,
       ]);
   }
   ```

2. **Run Tests Before Committing**
   ```bash
   php artisan test
   ```

## Commit Guidelines

### Commit Message Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types

- **feat**: A new feature
- **fix**: A bug fix
- **docs**: Documentation only changes
- **style**: Code style changes (formatting, missing semi-colons, etc.)
- **refactor**: Code change that neither fixes a bug nor adds a feature
- **perf**: Performance improvement
- **test**: Adding missing tests
- **chore**: Changes to build process or auxiliary tools

### Examples

```bash
feat(investment): add wallet deposit functionality

- Implement deposit request creation
- Add admin approval workflow
- Create notification system

Closes #123
```

```bash
fix(auth): resolve login redirect issue

Fixed redirect loop when user is already authenticated

Fixes #456
```

### Commit Best Practices

- Use present tense ("add feature" not "added feature")
- Use imperative mood ("move cursor to..." not "moves cursor to...")
- Limit first line to 72 characters
- Reference issues and pull requests after first line
- Keep commits atomic (one logical change per commit)

## Pull Request Process

1. **Create a Feature Branch**
   ```bash
   git checkout -b feature/amazing-feature develop
   ```

2. **Make Your Changes**
   - Write clean, readable code
   - Follow coding standards
   - Add tests if applicable
   - Update documentation

3. **Test Your Changes**
   ```bash
   # Run tests
   php artisan test
   
   # Check code style
   ./vendor/bin/pint
   
   # Build assets
   npm run build
   ```

4. **Commit Your Changes**
   ```bash
   git add .
   git commit -m "feat: add amazing feature"
   ```

5. **Push to Your Fork**
   ```bash
   git push origin feature/amazing-feature
   ```

6. **Open a Pull Request**
   - Provide a clear title and description
   - Reference any related issues
   - Include screenshots for UI changes
   - Ensure all checks pass

### Pull Request Template

```markdown
## Description
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
- [ ] Unit tests pass
- [ ] Feature tests pass
- [ ] Manual testing completed

## Checklist
- [ ] Code follows style guidelines
- [ ] Self-review completed
- [ ] Comments added for complex code
- [ ] Documentation updated
- [ ] No new warnings generated
- [ ] Tests added/updated
- [ ] All tests pass

## Screenshots (if applicable)
Add screenshots here

## Related Issues
Closes #(issue number)
```

## Bug Reports

### Before Submitting

- Check the documentation
- Search existing issues
- Try to reproduce the issue
- Collect relevant information

### Template

```markdown
**Describe the bug**
A clear and concise description of what the bug is.

**To Reproduce**
Steps to reproduce the behavior:
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

**Expected behavior**
What you expected to happen.

**Screenshots**
If applicable, add screenshots.

**Environment:**
 - OS: [e.g. Windows 10]
 - PHP Version: [e.g. 8.1]
 - Laravel Version: [e.g. 10.x]
 - Browser: [e.g. Chrome, Safari]

**Additional context**
Any other relevant information.
```

## Feature Requests

### Template

```markdown
**Is your feature request related to a problem?**
A clear description of the problem.

**Describe the solution you'd like**
Clear description of what you want to happen.

**Describe alternatives you've considered**
Any alternative solutions or features you've considered.

**Additional context**
Any other context, screenshots, or examples.
```

## Style Guides

### PHP Documentation

```php
/**
 * Create a new investment project.
 *
 * @param  array  $data
 * @return \App\Models\Investment\Project
 * @throws \Exception
 */
public function createProject(array $data): Project
{
    // Implementation
}
```

### Blade Templates

```blade
{{-- Component description --}}
<div class="container mx-auto px-4">
    {{-- Content here --}}
    @if ($condition)
        <p>{{ $message }}</p>
    @endif
</div>
```

### CSS/TailwindCSS

```html
<!-- Use semantic HTML with Tailwind utilities -->
<article class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Title</h2>
    <p class="text-gray-700 leading-relaxed">Content</p>
</article>
```

## Questions?

Feel free to reach out:
- Email: support@growupagro.com
- GitHub Issues: [Create an issue](https://github.com/yourusername/growupagro/issues)
- Discussions: [GitHub Discussions](https://github.com/yourusername/growupagro/discussions)

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

---

Thank you for contributing to Growup Agro! 🌾
