<?php

interface Middleware {
    /**
     * Handle an incoming request.
     * @param callable $next
     * @param array $args
     */
    public function handle(callable $next, $args = []);
}
