import { Component } from "@angular/core";
import { RouterLink } from "@angular/router";
import { CmsService } from "../services/cms.service";

@Component({
  selector: "app-transparency",
  standalone: true,
  imports: [RouterLink],
  templateUrl: "./transparency.component.html"
})
export class TransparencyComponent {
  constructor(readonly cms: CmsService) {}
}
