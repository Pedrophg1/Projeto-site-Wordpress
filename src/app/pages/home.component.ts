import { Component } from "@angular/core";
import { RouterLink } from "@angular/router";
import { CmsService } from "../services/cms.service";

@Component({
  selector: "app-home",
  standalone: true,
  imports: [RouterLink],
  templateUrl: "./home.component.html"
})
export class HomeComponent {
  constructor(readonly cms: CmsService) {}
}
