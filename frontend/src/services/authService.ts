// This file contains the functions React uses to communicate with Laravel's authentication endpoints.
import api, { initializeCsrf } from './api';

// User information returned by Laravel
// TypeScript can now help us catch mistakes when accessing user properties.
export interface User {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'driver' | 'customer';
}

// Register a new customer
export const register = async (
    name: string,
    email: string,
    password: string,
    password_confirmation: string,
): Promise<User> => {
    await initializeCsrf();

    const response = await api.post('/api/register', {
        name,
        email,
        password,
        password_confirmation,
    });

    return response.data.user;
};

// Log in an existing user
export const login = async (
    email: string,
    password: string,
): Promise<User> => {
    await initializeCsrf();

    const response = await api.post('/api/login', {
        email,
        password,
    });

    return response.data.user;
};

// Log out the authenticated user
export const logout = async (): Promise<void> => {
    await api.post('/api/logout');
};

// Get the currently authenticated user
export const getCurrentUser = async (): Promise<User> => {
    const response = await api.get('/api/user');

    return response.data.user;
};
