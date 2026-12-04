<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:output method="html" encoding="UTF-8" omit-xml-declaration="yes"/>
  <xsl:template match="/navigation"><xsl:for-each select="item"><a href="{@href}"><xsl:value-of select="."/></a></xsl:for-each></xsl:template>
</xsl:stylesheet>
