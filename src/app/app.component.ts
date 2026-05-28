import { Component, signal } from "@angular/core";
import { RouterLink, RouterLinkActive, RouterOutlet } from "@angular/router";

@Component({
  selector: "app-root",
  standalone: true,
  imports: [RouterOutlet, RouterLink, RouterLinkActive],
  templateUrl: "./app.component.html"
})
export class AppComponent {
  readonly menuOpen = signal(false);
  readonly lightTheme = signal(localStorage.getItem("codise-theme") === "light");

  constructor() {
    this.applyTheme();
  }

  toggleMenu(): void {
    this.menuOpen.update((value) => !value);
  }

  closeMenu(): void {
    this.menuOpen.set(false);
  }

  toggleTheme(): void {
    this.lightTheme.update((value) => !value);
    localStorage.setItem("codise-theme", this.lightTheme() ? "light" : "dark");
    this.applyTheme();
  }

  search(event: SubmitEvent): void {
    event.preventDefault();
    const form = event.target as HTMLFormElement;
    const input = form.querySelector<HTMLInputElement>("#searchInput");
    const term = input?.value.trim().toLowerCase() || "";

    document.querySelectorAll<HTMLElement>("[data-search-item]").forEach((item) => {
      const matches = item.textContent?.toLowerCase().includes(term) ?? false;
      item.classList.toggle("is-hidden", Boolean(term) && !matches);
    });
  }

  private applyTheme(): void {
    document.body.classList.toggle("light-theme", this.lightTheme());
  }
}
