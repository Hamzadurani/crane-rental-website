# Git Repository Setup Complete

Your WordPress site has been set up with Git version control.

## Files Created

1. **`.gitignore`** - Excludes sensitive files and directories from Git
2. **`.gitattributes`** - Handles line endings and file types
3. **`README.md`** - Project documentation
4. **`wp-config.example.php`** - Template configuration file

## Security Note

⚠️ **IMPORTANT**: `wp-config.php` has been removed from Git tracking. This file contains sensitive database credentials and should NEVER be committed to version control.

If you need to share configuration, use `wp-config.example.php` as a template.

## Next Steps

### 1. Commit the Changes
```bash
git commit -m "Initial setup: Add .gitignore, README, and configuration files"
```

### 2. Remove wp-config.php from Git History (if it was previously committed)
If `wp-config.php` was committed in previous commits, you should remove it from Git history:
```bash
git filter-branch --force --index-filter "git rm --cached --ignore-unmatch wp-config.php" --prune-empty --tag-name-filter cat -- --all
```

Or use BFG Repo-Cleaner (recommended):
```bash
# Download BFG: https://rtyley.github.io/bfg-repo-cleaner/
java -jar bfg.jar --delete-files wp-config.php
git reflog expire --expire=now --all
git gc --prune=now --aggressive
```

### 3. Create a Remote Repository (Optional)

If you want to push to GitHub, GitLab, or another remote:

```bash
# Create repository on GitHub/GitLab first, then:
git remote add origin https://github.com/yourusername/crane-rental-website.git
git branch -M main
git push -u origin main
```

### 4. Daily Workflow

```bash
# Check status
git status

# Add changes
git add .

# Commit changes
git commit -m "Description of changes"

# Push to remote (if configured)
git push
```

## What's Excluded from Git

The `.gitignore` file excludes:
- ✅ `wp-config.php` (sensitive database credentials)
- ✅ `wp-content/uploads/` (user-uploaded media)
- ✅ `wp-content/upgrade/` (temporary upgrade files)
- ✅ Cache and log files
- ✅ Node modules and vendor directories
- ✅ Database backup files
- ✅ IDE configuration files

## What's Included in Git

- ✅ WordPress core files
- ✅ Custom themes (including `astra-child`)
- ✅ Plugin files
- ✅ Configuration templates
- ✅ Documentation

## Tips

1. **Always review changes** before committing:
   ```bash
   git diff
   git status
   ```

2. **Use meaningful commit messages**:
   ```bash
   git commit -m "Add custom post types for fleet management"
   ```

3. **Create branches for features**:
   ```bash
   git checkout -b feature/new-feature
   git commit -m "Add new feature"
   git checkout main
   git merge feature/new-feature
   ```

4. **Keep wp-config.php local**: Never commit this file, even if you change passwords.

## Troubleshooting

### If you accidentally commit wp-config.php:
```bash
git rm --cached wp-config.php
git commit -m "Remove wp-config.php from tracking"
```

### To see what files are tracked:
```bash
git ls-files
```

### To see ignored files:
```bash
git status --ignored
```

