---
description: Push the project to GitHub
---

This workflow will help you push your project to GitHub.

1. **Initialize Git (if not already done)**
   If this is a new project, we need to initialize git.
   // turbo
   ```bash
   git init
   ```

2. **Add all files to staging**
   // turbo
   ```bash
   git add .
   ```

3. **Commit your changes**
   // turbo
   ```bash
   git commit -m "Initial commit of Microblog application"
   ```

4. **Create a repository on GitHub**
   You need to go to [GitHub.com/new](https://github.com/new) and create a new empty repository.
   Name it `microblog` or whatever you prefer.
   **Do not** initialize it with a README, .gitignore, or License (we already have files).

5. **Link your local repository to GitHub**
   Replace `YOUR_USERNAME` and `REPO_NAME` with your actual details.
   ```bash
   git remote add origin https://github.com/YOUR_USERNAME/REPO_NAME.git
   git branch -M main
   git push -u origin main
   ```

   *If you already have a remote 'origin', you can remove it first:*
   ```bash
   git remote remove origin
   ```
