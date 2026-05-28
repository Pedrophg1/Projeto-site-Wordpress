import { Component } from "@angular/core";
import { FormsModule } from "@angular/forms";
import { RouterLink } from "@angular/router";
import { CmsService, DocumentGroup, NewsItem, TransparencyCategory } from "../services/cms.service";

@Component({
  selector: "app-admin",
  standalone: true,
  imports: [FormsModule, RouterLink],
  templateUrl: "./admin.component.html"
})
export class AdminComponent {
  activeSection: "dashboard" | "posts" | "pages" | "media" = "dashboard";
  feedback = "Nenhuma alteração salva nesta sessão.";

  news: NewsItem[] = this.clone(this.cms.news());
  categories: TransparencyCategory[] = this.clone(this.cms.transparencyCategories());
  documentGroups: DocumentGroup[] = this.clone(this.cms.documentGroups());

  constructor(private readonly cms: CmsService) {}

  setSection(section: "dashboard" | "posts" | "pages" | "media"): void {
    this.activeSection = section;
  }

  addNews(): void {
    this.news.push({
      tag: "Nova categoria",
      title: "Nova notícia",
      description: "Descrição da notícia."
    });
    this.activeSection = "posts";
    this.feedback = "Nova notícia criada. Revise e clique em Atualizar notícias.";
  }

  removeNews(index: number): void {
    this.news.splice(index, 1);
  }

  saveNews(): void {
    this.cms.updateNews(this.clone(this.news));
    this.feedback = "Notícias atualizadas no site.";
  }

  addCategory(): void {
    const next = String(this.categories.length + 1).padStart(2, "0");
    this.categories.push({
      number: next,
      title: "Nova categoria",
      description: "Descrição da categoria.",
      fragment: `categoria-${next}`
    });
    this.activeSection = "pages";
    this.feedback = "Novo card de página criado. Revise e clique em Atualizar conteúdo.";
  }

  removeCategory(index: number): void {
    this.categories.splice(index, 1);
  }

  saveCategories(): void {
    this.cms.updateTransparencyCategories(this.clone(this.categories));
    this.feedback = "Conteúdo da página de transparência atualizado.";
  }

  addGroup(): void {
    const id = `grupo-${this.documentGroups.length + 1}`;
    this.documentGroups.push({
      id,
      title: "Novo grupo",
      count: "1 arquivo",
      items: [
        {
          type: "pdf",
          title: "Novo documento",
          meta: "Publicado em 01/01/2026 · 1 MB · Documento oficial"
        }
      ]
    });
    this.activeSection = "media";
    this.feedback = "Novo grupo de documentos criado. Revise e clique em Atualizar biblioteca.";
  }

  removeGroup(index: number): void {
    this.documentGroups.splice(index, 1);
  }

  addDocument(group: DocumentGroup): void {
    group.items.push({
      type: "pdf",
      title: "Novo documento",
      meta: "Publicado em 01/01/2026 · 1 MB · Documento oficial"
    });
    group.count = `${group.items.length} arquivo${group.items.length === 1 ? "" : "s"}`;
    this.feedback = `Novo documento adicionado em ${group.title}.`;
  }

  removeDocument(group: DocumentGroup, index: number): void {
    group.items.splice(index, 1);
    group.count = `${group.items.length} arquivo${group.items.length === 1 ? "" : "s"}`;
  }

  saveDocuments(): void {
    this.cms.updateDocumentGroups(this.clone(this.documentGroups));
    this.feedback = "Biblioteca de documentos atualizada.";
  }

  resetAll(): void {
    this.cms.reset();
    this.news = this.clone(this.cms.news());
    this.categories = this.clone(this.cms.transparencyCategories());
    this.documentGroups = this.clone(this.cms.documentGroups());
    this.feedback = "Dados restaurados para o conteúdo inicial.";
  }

  private clone<T>(value: T): T {
    return JSON.parse(JSON.stringify(value)) as T;
  }
}
