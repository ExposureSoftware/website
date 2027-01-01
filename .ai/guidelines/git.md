## Git History

Commit history matters in this project. Keep it clean, atomic and useful to someone reading `git log` later.

- One logical change per commit. Each commit should build and pass the tests on its own.
- Don't mix unrelated changes: keep refactors, formatting, dependency changes and behavior changes in separate commits (e.g. "Add Laravel Pint With the Laravel Preset", then "Apply Pint").
- Commit tests together with the change they cover.
- Subject line: imperative mood, Title Case, no trailing period, about 72 characters at most (e.g. "Keep Public Contact Details in Config, Not Env").
- Body, when the subject isn't enough: explain why the change was made and anything non-obvious, not a line-by-line list of what the diff already shows.
- Fold fixes for unmerged work into the commit they belong to instead of stacking "fix" commits on a pull request branch. Ask before force-pushing.
- Land changes on `master` through pull requests.
