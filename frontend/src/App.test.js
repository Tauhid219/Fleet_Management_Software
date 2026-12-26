import { render, screen } from '@testing-library/react';
import App from './App';

beforeEach(() => localStorage.clear());

test('shows the login page first', () => {
  window.history.pushState({}, '', '/');
  const { container } = render(<App />);

  expect(container.querySelector('input[type=email]')).toBeInTheDocument();
  expect(container.querySelector('input[type=password]')).toBeInTheDocument();
});

test('sends a visitor without a token to the login page', () => {
  window.history.pushState({}, '', '/dashboard');
  render(<App />);

  expect(window.location.pathname).toBe('/');
  expect(screen.getByRole('button', { name: /sign in/i })).toBeInTheDocument();
});
