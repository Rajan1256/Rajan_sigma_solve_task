import { defineStore } from 'pinia';
import axios from 'axios';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: localStorage.getItem('token') || null,
        loading: false,
    }),
    getters: {
        isAuthenticated: (state) => !!state.token,
    },
    actions: {
        async requestOtp(email) {
            await axios.post('/api/auth/request-otp', { email });
        },
        async verifyOtp(email, otp) {
            const response = await axios.post('/api/auth/verify-otp', { email, otp });
            this.token = response.data.access_token;
            localStorage.setItem('token', this.token);
            axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
            await this.fetchUser();
            return response.data; // Return full data to check needs_password
        },
        async setPassword(password, password_confirmation) {
            await axios.post('/api/auth/set-password', {
                password,
                password_confirmation
            });
        },
        async fetchUser() {
            if (!this.token) return;
            try {
                const response = await axios.get('/api/user');
                this.user = response.data;
            } catch (error) {
                this.logout();
            }
        },
        logout() {
            this.token = null;
            this.user = null;
            localStorage.removeItem('token');
            delete axios.defaults.headers.common['Authorization'];
        }
    }
});
