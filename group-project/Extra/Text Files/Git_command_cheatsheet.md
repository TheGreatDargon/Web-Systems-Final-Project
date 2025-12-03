# Create your new branch
git checkout -b new-branch-name

# Switch working branch
git checkout <branch name>

# Make changes to files
# Stage Your Changes
git add .

# Commit your changes to the branch
git commit -m "Your commit message"

# push changes to repo
git push origin main

# pull changes from repo
git pull origin main

# Switch back to the main branch
git checkout main
# Merge the main branch with your new branch
git merge new-branch-name

make sure to sync changes in visual studio
# Optional. Delete the new branch.
git branch -d new-branch-name