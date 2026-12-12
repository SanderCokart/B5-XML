# B5 XML — XML coursework (Domein B Level 5)

Module reader: `B5 XML.pdf`. Six study blocks: XML basics and tree/syntax,
browser display and validation, XSD schema design, reading XML with PHP
SimpleXML, and serving XML from PHP. The graded final assignment is the
`eindopdracht\` set: `personen.xml` (8 people) + `personen.xsd` +
`personen.php` (HTML table) + `personen_view.php` (raw XML).

## What the assignment was

Module B5 (Level 5, ~50 hours, reader: `B5 XML.pdf`): learn what XML is
and use it from PHP. Six study blocks — XML intro/uses (sketch a weather
page), tree syntax/elements/attributes, namespaces/display/validation
(own guestbook XML with ≥6 messages), XSD schema design (schemas for the
CD catalog and the guestbook), reading XML with SimpleXML (CD/plant
catalogs, own guestbook), and serving XML from PHP. Graded final
assignment: a validated `personen.xml` (≥8 people) with its XSD schema,
an HTML table page, and a PHP page that returns the XML to the browser.

## Stack after modernization

- PHP 8.2 (installed at `D:\PHP\8.2.11`), SimpleXML/DOM — no database
- Bootstrap 5.3.3 (CDN) for the final-assignment table page

## Run

```powershell
php -S 127.0.0.1:8005 -t .
```

Then open <http://127.0.0.1:8005/eindopdracht/personen.php>.

## Verify

Both pages return HTTP 200 (`personen_view.php` as `text/xml`);
`personen.xml` validates against `personen.xsd`, and the guestbook XML
validates against its (corrected) schema in `studieblokken\`.
`b5-query-log.txt` equivalents are not applicable — this project has no DB.
