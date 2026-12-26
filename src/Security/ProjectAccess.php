<?php

namespace App\Security;

use App\Entity\Project;
use App\Entity\Task;
use App\Entity\User;

final class ProjectAccess
{
    public function canViewProject(User $user, Project $project): bool
    {
        return $user->getPrimaryRole() !== User::ROLE_USER
            || $project->getUsers()->contains($user);
    }

    public function canViewTask(User $user, Task $task): bool
    {
        if ($user->getPrimaryRole() !== User::ROLE_USER) {
            return true;
        }

        $project = $task->getProject();

        return $project !== null
            ? $project->getUsers()->contains($user) || $task->getAssignedUser() === $user
            : $task->getAssignedUser() === $user;
    }

    public function canUpdateTask(User $user, Task $task): bool
    {
        if ($user->getPrimaryRole() === User::ROLE_ADMIN) {
            return true;
        }

        return $user->getPrimaryRole() === User::ROLE_USER
            && $task->getAssignedUser() === $user
            && $this->canViewTask($user, $task);
    }

    public function requireProjectView(User $user, Project $project): void
    {
        if (!$this->canViewProject($user, $project)) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException();
        }
    }

    public function requireTaskView(User $user, Task $task): void
    {
        if (!$this->canViewTask($user, $task)) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException();
        }
    }

    public function requireTaskUpdate(User $user, Task $task): void
    {
        if (!$this->canUpdateTask($user, $task)) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException();
        }
    }
}
