import { Component } from "@angular/core";
import { RouterLink } from "@angular/router";
import { CmsService } from "../services/cms.service";

@Component({
  selector: "app-documents",
  standalone: true,
  imports: [RouterLink],
  templateUrl: "./documents.component.html"
})
export class DocumentsComponent {
  constructor(readonly cms: CmsService) {}
}
