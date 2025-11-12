@echo off
echo ============================================
echo  DEPLOY LARAVEL PROJECT TO GITHUB
echo ============================================
echo.

REM Bước 1: Cấu hình Git (Thay YOUR_NAME và YOUR_EMAIL bằng thông tin của bạn)
echo [1/7] Configuring Git...
git config --global user.name "YOUR_NAME"
git config --global user.email "YOUR_EMAIL"

REM Bước 2: Khởi tạo Git repository
echo [2/7] Initializing Git repository...
git init

REM Bước 3: Tạo .gitignore file
echo [3/7] Creating .gitignore...
echo /vendor > .gitignore
echo /node_modules >> .gitignore
echo /public/hot >> .gitignore
echo /public/storage >> .gitignore
echo /storage/*.key >> .gitignore
echo .env >> .gitignore
echo .env.backup >> .gitignore
echo .phpunit.result.cache >> .gitignore
echo Homestead.json >> .gitignore
echo Homestead.yaml >> .gitignore
echo npm-debug.log >> .gitignore
echo yarn-error.log >> .gitignore
echo /.idea >> .gitignore
echo /.vscode >> .gitignore

REM Bước 4: Add all files
echo [4/7] Adding files to Git...
git add .

REM Bước 5: Commit
echo [5/7] Creating first commit...
git commit -m "Initial commit - Laravel E-commerce Project"

REM Bước 6: Rename branch to main
echo [6/7] Renaming branch to main...
git branch -M main

REM Bước 7: Add remote (THAY YOUR_USERNAME/YOUR_REPO bằng GitHub repo của bạn)
echo [7/7] Adding remote repository...
echo.
echo ============================================
echo  IMPORTANT: Update the remote URL below!
echo ============================================
echo Replace YOUR_USERNAME/YOUR_REPO with your actual GitHub repository
echo Example: git remote add origin https://github.com/username/laravel-ecommerce.git
echo.
pause

git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git

REM Push to GitHub
echo.
echo Pushing to GitHub...
git push -u origin main

echo.
echo ============================================
echo  DEPLOYMENT COMPLETE!
echo ============================================
pause
