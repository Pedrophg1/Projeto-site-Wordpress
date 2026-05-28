import { Injectable, computed, signal } from "@angular/core";

export type NewsItem = {
  tag: string;
  title: string;
  description: string;
};

export type TransparencyCategory = {
  number: string;
  title: string;
  description: string;
  fragment: string;
};

export type DocumentItem = {
  type: "pdf" | "doc" | "xls";
  title: string;
  meta: string;
};

export type DocumentGroup = {
  id: string;
  title: string;
  count: string;
  items: DocumentItem[];
};

type CmsData = {
  news: NewsItem[];
  transparencyCategories: TransparencyCategory[];
  documentGroups: DocumentGroup[];
};

const storageKey = "codise-local-cms";

const initialData: CmsData = {
  news: [
    {
      tag: "Inovação",
      title: "CODISE fortalece inovação industrial e aproxima empresas de novas oportunidades",
      description: "Projetos estratégicos ganham visibilidade com comunicação mais direta, institucional e moderna."
    },
    {
      tag: "Atendimento",
      title: "Apoio ao investidor ganha nova área de atendimento",
      description: "Canais de orientação ajudam empresas a entender etapas, documentos e possibilidades de instalação."
    },
    {
      tag: "Infraestrutura",
      title: "Distrito Industrial recebe ações de revitalização",
      description: "Melhorias reforçam a competitividade e a organização dos espaços produtivos."
    }
  ],
  transparencyCategories: [
    {
      number: "01",
      title: "Licitações",
      description: "Editais, atas, avisos, homologações e resultados de processos licitatórios.",
      fragment: "licitacoes"
    },
    {
      number: "02",
      title: "Contratos",
      description: "Contratos vigentes, aditivos, extratos, termos de referência e anexos.",
      fragment: "contratos"
    },
    {
      number: "03",
      title: "Receitas e despesas",
      description: "Execução orçamentária, pagamentos, empenhos e demonstrativos financeiros.",
      fragment: "despesas"
    },
    {
      number: "04",
      title: "Relatórios de gestão",
      description: "Resultados anuais, metas, indicadores estratégicos e prestação de contas.",
      fragment: "relatorios"
    },
    {
      number: "05",
      title: "Governança",
      description: "Normas internas, organograma, planejamento, integridade e gestão de riscos.",
      fragment: "governanca"
    },
    {
      number: "06",
      title: "Convênios",
      description: "Acordos, parcerias, planos de trabalho e documentos de acompanhamento.",
      fragment: "convenios"
    },
    {
      number: "07",
      title: "Auditoria e controle",
      description: "Pareceres, recomendações, auditorias internas e respostas institucionais.",
      fragment: "auditoria"
    },
    {
      number: "08",
      title: "Acesso à informação",
      description: "Pedidos frequentes, SIC, prazos, recursos e orientações ao cidadão.",
      fragment: "acesso"
    }
  ],
  documentGroups: [
    {
      id: "licitacoes",
      title: "Licitações",
      count: "4 arquivos",
      items: [
        {
          type: "pdf",
          title: "Edital de concorrência pública 001/2026",
          meta: "Publicado em 12/03/2026 · 2.4 MB · Processo administrativo"
        },
        {
          type: "doc",
          title: "Termo de referência para serviços de engenharia",
          meta: "Publicado em 18/02/2026 · 860 KB · Minuta editável"
        }
      ]
    },
    {
      id: "contratos",
      title: "Contratos",
      count: "8 arquivos",
      items: [
        {
          type: "pdf",
          title: "Contrato 014/2026 - manutenção predial",
          meta: "Publicado em 08/04/2026 · 1.8 MB · Contrato vigente"
        },
        {
          type: "pdf",
          title: "Primeiro termo aditivo ao contrato 009/2025",
          meta: "Publicado em 22/01/2026 · 740 KB · Aditivo contratual"
        }
      ]
    },
    {
      id: "despesas",
      title: "Receitas e despesas",
      count: "6 arquivos",
      items: [
        {
          type: "xls",
          title: "Execução orçamentária - 1º trimestre de 2026",
          meta: "Publicado em 15/04/2026 · 1.1 MB · Planilha consolidada"
        },
        {
          type: "pdf",
          title: "Demonstrativo de pagamentos mensais",
          meta: "Publicado em 05/05/2026 · 960 KB · Relatório financeiro"
        }
      ]
    },
    {
      id: "relatorios",
      title: "Relatórios de gestão",
      count: "5 arquivos",
      items: [
        {
          type: "pdf",
          title: "Relatório anual de gestão 2025",
          meta: "Publicado em 30/03/2026 · 4.6 MB · Prestação de contas"
        }
      ]
    },
    {
      id: "governanca",
      title: "Governança",
      count: "7 arquivos",
      items: [
        {
          type: "pdf",
          title: "Plano de integridade e gestão de riscos",
          meta: "Publicado em 11/02/2026 · 2.2 MB · Governança institucional"
        }
      ]
    },
    {
      id: "convenios",
      title: "Convênios",
      count: "3 arquivos",
      items: [
        {
          type: "pdf",
          title: "Plano de trabalho de cooperação técnica",
          meta: "Publicado em 19/03/2026 · 1.3 MB · Parceria institucional"
        }
      ]
    },
    {
      id: "auditoria",
      title: "Auditoria e controle",
      count: "4 arquivos",
      items: [
        {
          type: "pdf",
          title: "Parecer de controle interno - exercício 2025",
          meta: "Publicado em 28/02/2026 · 1.9 MB · Controle interno"
        }
      ]
    },
    {
      id: "acesso",
      title: "Acesso à informação",
      count: "5 arquivos",
      items: [
        {
          type: "doc",
          title: "Modelo de solicitação de informação pública",
          meta: "Publicado em 10/01/2026 · 320 KB · Formulário editável"
        }
      ]
    }
  ]
};

@Injectable({ providedIn: "root" })
export class CmsService {
  private readonly state = signal<CmsData>(this.normalize(this.load()));

  readonly news = computed(() => this.state().news);
  readonly transparencyCategories = computed(() => this.state().transparencyCategories);
  readonly documentGroups = computed(() => this.state().documentGroups);

  updateNews(news: NewsItem[]): void {
    this.patch({ news });
  }

  updateTransparencyCategories(transparencyCategories: TransparencyCategory[]): void {
    this.patch({ transparencyCategories });
  }

  updateDocumentGroups(documentGroups: DocumentGroup[]): void {
    this.patch({ documentGroups });
  }

  reset(): void {
    this.state.set(this.clone(initialData));
    localStorage.removeItem(storageKey);
  }

  private patch(partial: Partial<CmsData>): void {
    const next = this.normalize({ ...this.state(), ...partial });
    this.state.set(next);
    localStorage.setItem(storageKey, JSON.stringify(next));
  }

  private load(): Partial<CmsData> {
    const saved = localStorage.getItem(storageKey);

    if (!saved) {
      return this.clone(initialData);
    }

    try {
      return JSON.parse(saved) as Partial<CmsData>;
    } catch {
      return this.clone(initialData);
    }
  }

  private normalize(data: Partial<CmsData>): CmsData {
    return {
      news: Array.isArray(data.news) ? data.news : this.clone(initialData.news),
      transparencyCategories: Array.isArray(data.transparencyCategories)
        ? data.transparencyCategories
        : this.clone(initialData.transparencyCategories),
      documentGroups: Array.isArray(data.documentGroups)
        ? data.documentGroups.map((group) => ({
            ...group,
            items: Array.isArray(group.items) ? group.items : []
          }))
        : this.clone(initialData.documentGroups)
    };
  }

  private clone<T>(value: T): T {
    return JSON.parse(JSON.stringify(value)) as T;
  }
}
