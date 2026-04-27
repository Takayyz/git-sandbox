# git-sandbox

A personal sandbox repository for testing and exploring git command behavior.

## Purpose

This repo is used to safely experiment with git commands without affecting any real project. Great for:

- Testing branching strategies and merge behavior
- Exploring rebase, cherry-pick, and history rewriting
- Verifying the behavior of lesser-known git options and flags
- Reproducing edge cases (detached HEAD, merge conflicts, etc.)

## Usage

Clone and experiment freely — this repo is meant to be broken and reset.

```sh
git clone https://github.com/Takayyz/git-sandbox.git
cd git-sandbox

# create a branch to test something
git switch -c experiment/my-test

# ... do stuff, then reset when done
git switch main
git branch -D experiment/my-test
```

## Notes

- Force-pushes and history rewrites are fair game here
- No CI, no code review — just raw git exploration
