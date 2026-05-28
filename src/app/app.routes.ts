import { Routes } from "@angular/router";
import { HomeComponent } from "./pages/home.component";
import { TransparencyComponent } from "./pages/transparency.component";
import { DocumentsComponent } from "./pages/documents.component";
import { AdminComponent } from "./pages/admin.component";

export const routes: Routes = [
  { path: "", component: HomeComponent, title: "CODISE Sergipe" },
  { path: "transparencia", component: TransparencyComponent, title: "Transparência | CODISE Sergipe" },
  { path: "documentos-transparencia", component: DocumentsComponent, title: "Documentos | CODISE Sergipe" },
  { path: "admin", component: AdminComponent, title: "CMS Local | CODISE Sergipe" },
  { path: "**", redirectTo: "" }
];
