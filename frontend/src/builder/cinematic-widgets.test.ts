import assert from "node:assert/strict"
import test from "node:test"

import { CINEMATIC_WIDGETS } from "./registry-cinematic.ts"

test("cinematic widgets expose marquee and size-guide with working defaults", () => {
  const types = CINEMATIC_WIDGETS.map((w) => w.type)
  assert.deepEqual(types, ["marquee", "size-guide"])
  for (const def of CINEMATIC_WIDGETS) {
    const node = def.create()
    assert.equal(node.type, def.type)
    for (const field of def.fields) assert.ok(field.key && field.label, `${def.type}.${field.key}`)
  }
  const marquee = CINEMATIC_WIDGETS[0].create()
  assert.ok(Array.isArray(marquee.props.items) && (marquee.props.items as unknown[]).length >= 2)
  assert.equal(marquee.props.pauseOnHover, true)
})
